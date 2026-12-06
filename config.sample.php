<?php
/**
 * Configuración de envío de correo (SMTP del hosting).
 *
 * CÓMO USAR:
 * 1. Copia este archivo como "config.php" en la misma carpeta.
 * 2. Rellena los datos reales.
 * 3. NO subas config.php a GitHub (ya está en .gitignore).
 *
 * Datos SMTP del hosting (cualquier proveedor con cPanel/Plesk):
 *  - Crea una casilla de correo del dominio, ej: contacto@consueloflores.cl,
 *    desde el panel de administración del hosting (sección "Cuentas de correo").
 *  - El panel te mostrará los datos de "Configuración del cliente de correo":
 *    servidor SMTP saliente, puerto y si usa SSL o TLS. Normalmente es
 *    mail.tudominio.cl o smtp.tudominio.cl, puerto 587 (TLS) o 465 (SSL).
 *  - El usuario SMTP suele ser el correo completo, y la contraseña es la
 *    que definiste al crear esa casilla (NO necesita "contraseña de app").
 *
 * Alternativa aún más simple en hosting compartido: PHP mail()
 *  - Si el hosting tiene bien configurado su servidor de correo (SPF/DKIM),
 *    a veces ni siquiera hace falta SMTP autenticado: basta con la función
 *    mail() nativa de PHP. Avísame si prefieres esa variante, es más corta.
 *
 * Google reCAPTCHA (anti-spam):
 *  - Entra a https://www.google.com/recaptcha/admin con tu cuenta de Google.
 *  - Registra el dominio "consueloflores.cl" (tipo reCAPTCHA v2 "Casilla de
 *    verificación No soy un robot").
 *  - Copia la "Site key" en contacto.html → data-sitekey="..." (reemplaza
 *    YOUR_SITE_KEY) y la "Secret key" abajo en 'recaptcha_secret'.
 */

return [
  // Servidor SMTP del hosting (reemplaza por el de tu proveedor real)
  'smtp_host'  => 'mail.consueloflores.cl',
  'smtp_port'  => 587,            // 587 = STARTTLS (recomendado) · 465 = SSL
  'smtp_secure'=> 'tls',          // 'tls' para 587, 'ssl' para 465

  // Credenciales de la casilla que envía (creada en el panel del hosting)
  'smtp_user'  => 'contacto@consueloflores.cl',
  'smtp_pass'  => 'PEGAR_CONTRASEÑA_DE_LA_CASILLA_AQUI',

  // De / Para
  'from_email' => 'contacto@consueloflores.cl',
  'from_name'  => 'Web Consuelo Flores',
  'to_email'   => 'psi.consuelofloresv@gmail.com', // a dónde llegan los mensajes (puede ser el Gmail de Consuelo o la misma casilla del dominio)
  'subject'    => 'Nuevo mensaje desde consueloflores.cl',

  // Google reCAPTCHA v2 (deja "" para desactivar la verificación)
  'recaptcha_secret' => 'PEGAR_SECRET_KEY_AQUI',
];
