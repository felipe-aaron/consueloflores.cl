<?php
/**
 * Procesa el formulario de contacto de consueloflores.cl
 * Envía el correo a través del SMTP de Gmail (autenticado),
 * para que pase SPF/DKIM y NO caiga en spam. Sin dependencias externas.
 *
 * Requiere un config.php (ver config.sample.php) con las credenciales SMTP.
 */

// ---- Cargar configuración (credenciales fuera del repo) ----
$cfgPath = __DIR__ . '/config.php';
if (!file_exists($cfgPath)) {
  responder_temprano('El correo no está configurado en el servidor.');
}
$CFG = require $cfgPath;

// ---- ¿AJAX o POST normal? ----
$esAjax = (
  (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
  || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
);

function responder($ok, $mensaje, $esAjax) {
  if ($esAjax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $ok, 'mensaje' => $mensaje]);
  } else {
    header('Location: contacto.html?' . ($ok ? 'enviado=1' : 'error=1'));
  }
  exit;
}
// Para errores antes de calcular $esAjax
function responder_temprano($mensaje) {
  header('Content-Type: application/json; charset=utf-8');
  http_response_code(500);
  echo json_encode(['ok' => false, 'mensaje' => $mensaje]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  responder(false, 'Método no permitido.', $esAjax);
}

// ---- Anti-spam: honeypot ----
if (!empty($_POST['website'])) {
  responder(true, 'Gracias, tu mensaje fue enviado.', $esAjax); // fingir éxito
}

// ---- Anti-spam: Google reCAPTCHA ----
if (!empty($CFG['recaptcha_secret'])) {
  $token = $_POST['g-recaptcha-response'] ?? '';
  if ($token === '' || !verificar_recaptcha($CFG['recaptcha_secret'], $token)) {
    responder(false, 'No pudimos verificar que no eres un robot. Intenta de nuevo.', $esAjax);
  }
}

// ---- Datos ----
$nombre  = trim($_POST['nombre']  ?? '');
$email   = trim($_POST['email']   ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

$errores = [];
if ($nombre === '')                                              $errores[] = 'nombre';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'email';
if ($mensaje === '')                                             $errores[] = 'mensaje';
if ($errores) {
  responder(false, 'Revisa los campos: ' . implode(', ', $errores) . '.', $esAjax);
}
if (preg_match('/[\r\n]/', $email . $nombre)) {
  responder(false, 'Datos inválidos.', $esAjax);
}

// ---- Cuerpo del correo ----
$cuerpo  = "Nuevo mensaje desde consueloflores.cl\r\n";
$cuerpo .= "--------------------------------\r\n";
$cuerpo .= "Nombre: $nombre\r\n";
$cuerpo .= "Email:  $email\r\n";
$cuerpo .= "--------------------------------\r\n";
$cuerpo .= "Mensaje:\r\n$mensaje\r\n";

list($ok, $detalle) = enviar_smtp($CFG, $email, $nombre, $cuerpo);

if ($ok) {
  responder(true, 'Gracias, recibí tu mensaje. Te responderé a la brevedad.', $esAjax);
} else {
  // $detalle queda en el log del servidor, no se expone al visitante
  error_log('contacto.php SMTP error: ' . $detalle);
  responder(false, 'No pudimos enviar el correo. Intenta por WhatsApp.', $esAjax);
}

/**
 * Cliente SMTP mínimo con STARTTLS/SSL y AUTH LOGIN.
 * Devuelve [bool ok, string detalle].
 */
function enviar_smtp($cfg, $replyEmail, $replyName, $cuerpo) {
  $host = $cfg['smtp_host'];
  $port = (int)$cfg['smtp_port'];
  $secure = $cfg['smtp_secure']; // 'tls' o 'ssl'

  $transport = ($secure === 'ssl') ? "ssl://$host" : "tcp://$host";
  $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
  $fp = @stream_socket_client("$transport:$port", $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
  if (!$fp) return [false, "No se pudo conectar: $errstr ($errno)"];
  stream_set_timeout($fp, 15);

  $leer = function() use ($fp) {
    $data = '';
    while ($line = fgets($fp, 515)) {
      $data .= $line;
      if (isset($line[3]) && $line[3] === ' ') break; // última línea de la respuesta
    }
    return $data;
  };
  $cmd = function($c) use ($fp, $leer) { fwrite($fp, $c . "\r\n"); return $leer(); };
  $code = function($resp) { return (int)substr(ltrim($resp), 0, 3); };

  $resp = $leer();
  if ($code($resp) !== 220) return [false, "Saludo inicial: $resp"];

  $ehloHost = $_SERVER['SERVER_NAME'] ?? 'localhost';
  $resp = $cmd("EHLO $ehloHost");
  if ($code($resp) !== 250) return [false, "EHLO: $resp"];

  if ($secure === 'tls') {
    $resp = $cmd('STARTTLS');
    if ($code($resp) !== 220) return [false, "STARTTLS: $resp"];
    if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
      return [false, 'No se pudo iniciar TLS'];
    }
    $resp = $cmd("EHLO $ehloHost");
    if ($code($resp) !== 250) return [false, "EHLO tras TLS: $resp"];
  }

  // AUTH LOGIN
  $resp = $cmd('AUTH LOGIN');
  if ($code($resp) !== 334) return [false, "AUTH LOGIN: $resp"];
  $resp = $cmd(base64_encode($cfg['smtp_user']));
  if ($code($resp) !== 334) return [false, "Usuario: $resp"];
  $resp = $cmd(base64_encode($cfg['smtp_pass']));
  if ($code($resp) !== 235) return [false, "Autenticación fallida: $resp"];

  // Sobre
  $resp = $cmd('MAIL FROM:<' . $cfg['from_email'] . '>');
  if ($code($resp) !== 250) return [false, "MAIL FROM: $resp"];
  $resp = $cmd('RCPT TO:<' . $cfg['to_email'] . '>');
  if ($code($resp) !== 250 && $code($resp) !== 251) return [false, "RCPT TO: $resp"];

  // DATA
  $resp = $cmd('DATA');
  if ($code($resp) !== 354) return [false, "DATA: $resp"];

  $asunto = '=?UTF-8?B?' . base64_encode($cfg['subject']) . '?=';
  $deNom  = '=?UTF-8?B?' . base64_encode($cfg['from_name']) . '?=';
  $headers  = "From: $deNom <" . $cfg['from_email'] . ">\r\n";
  $headers .= 'Reply-To: ' . preg_replace('/[<>\r\n]/', '', $replyName) . " <$replyEmail>\r\n";
  $headers .= "To: <" . $cfg['to_email'] . ">\r\n";
  $headers .= "Subject: $asunto\r\n";
  $headers .= "MIME-Version: 1.0\r\n";
  $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
  $headers .= "Date: " . date('r') . "\r\n";

  // Evitar que una línea con sólo "." corte el mensaje
  $cuerpoSeguro = preg_replace('/^\./m', '..', $cuerpo);
  fwrite($fp, $headers . "\r\n" . $cuerpoSeguro . "\r\n.\r\n");
  $resp = $leer();
  if ($code($resp) !== 250) return [false, "Envío DATA: $resp"];

  $cmd('QUIT');
  fclose($fp);
  return [true, 'OK'];
}

/**
 * Verifica el token de Google reCAPTCHA contra la API de Google.
 */
function verificar_recaptcha($secret, $token) {
  $ctx = stream_context_create([
    'http' => [
      'method'  => 'POST',
      'header'  => 'Content-Type: application/x-www-form-urlencoded',
      'content' => http_build_query(['secret' => $secret, 'response' => $token]),
      'timeout' => 10,
    ],
  ]);
  $respuesta = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $ctx);
  if ($respuesta === false) return false;
  $datos = json_decode($respuesta, true);
  return !empty($datos['success']);
}
