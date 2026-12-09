<?php
/**
 * Procesa el formulario de contacto de consueloflores.cl
 * Envía el correo con mail() nativo de PHP: el dominio ya tiene SPF y DKIM
 * configurados en cPanel para este servidor, por lo que no requiere SMTP
 * autenticado contra una casilla de correo.
 *
 * Config opcional en config.php (ver config.sample.php) para:
 *  - Cambiar destinatario / remitente.
 *  - Activar reCAPTCHA v3 (anti-spam, invisible).
 */

// ---- Configuración (con valores por defecto si no existe config.php) ----
$cfgPath = __DIR__ . '/config.php';
$CFG = file_exists($cfgPath) ? require $cfgPath : [];
$CFG += [
  'from_email' => 'contacto@consueloflores.cl',
  'from_name'  => 'Web Consuelo Flores',
  'to_email'   => 'psi.consuelofloresv@gmail.com',
  'subject'    => 'Nuevo mensaje desde consueloflores.cl',
  'recaptcha_secret' => '',
  'recaptcha_min_score' => 0.5,
];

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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  responder(false, 'Método no permitido.', $esAjax);
}

// ---- Anti-spam: honeypot ----
if (!empty($_POST['website'])) {
  responder(true, 'Gracias, tu mensaje fue enviado.', $esAjax); // fingir éxito
}

// ---- Anti-spam: Google reCAPTCHA v3 (invisible, basado en score) ----
if (!empty($CFG['recaptcha_secret'])) {
  $token = $_POST['g-recaptcha-response'] ?? '';
  if ($token === '' || !verificar_recaptcha($CFG['recaptcha_secret'], $token, (float)$CFG['recaptcha_min_score'])) {
    responder(false, 'No pudimos verificar tu solicitud. Intenta de nuevo o escríbenos por WhatsApp.', $esAjax);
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

// ---- Cabeceras (From válido del propio dominio + Reply-To del visitante) ----
$asunto       = '=?UTF-8?B?' . base64_encode($CFG['subject']) . '?=';
$deNombre     = '=?UTF-8?B?' . base64_encode($CFG['from_name']) . '?=';
$nombreSeguro = preg_replace('/[<>\r\n]/', '', $nombre);

$headers  = "From: $deNombre <" . $CFG['from_email'] . ">\r\n";
$headers .= "Reply-To: $nombreSeguro <$email>\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$ok = @mail($CFG['to_email'], $asunto, $cuerpo, $headers, '-f' . $CFG['from_email']);

if ($ok) {
  responder(true, 'Gracias, recibí tu mensaje. Te responderé a la brevedad.', $esAjax);
} else {
  error_log('contacto.php: mail() devolvió false al enviar a ' . $CFG['to_email']);
  responder(false, 'No pudimos enviar el correo. Intenta por WhatsApp.', $esAjax);
}

/**
 * Verifica el token de reCAPTCHA v3 contra la API de Google.
 * v3 no bloquea por "humano/bot" binario: devuelve un score 0.0–1.0.
 */
function verificar_recaptcha($secret, $token, $minScore) {
  $ctx = stream_context_create([
    'http' => [
      'method'  => 'POST',
      'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
      'content' => http_build_query([
        'secret'   => $secret,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
      ]),
      'timeout' => 10,
    ],
  ]);
  $respuesta = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $ctx);
  if ($respuesta === false) return false;
  $datos = json_decode($respuesta, true);
  if (empty($datos['success'])) return false;
  return ($datos['score'] ?? 0) >= $minScore;
}
