<?php
/**
 * Configuración opcional del formulario de contacto.
 *
 * Este archivo es opcional: si no existe config.php, contacto.php usa
 * valores por defecto razonables. Créalo solo si quieres personalizar
 * el destinatario o activar reCAPTCHA v3.
 *
 * CÓMO USAR:
 * 1. Copia este archivo como "config.php" en la misma carpeta.
 * 2. Rellena los datos que quieras cambiar (puedes omitir el resto).
 * 3. NO subas config.php a GitHub (ya está en .gitignore).
 *
 * Google reCAPTCHA v3 (anti-spam, invisible, sin desafíos visuales):
 *  - Entra a https://www.google.com/recaptcha/admin/create
 *  - Elige tipo "reCAPTCHA v3" y agrega el dominio "consueloflores.cl".
 *  - Copia la "Site Key" en contacto.html → el script con ?render=TU_SITE_KEY
 *    y en assets/js/main.js → RECAPTCHA_SITE_KEY (reemplaza TU_SITE_KEY).
 *  - Copia la "Secret Key" abajo en 'recaptcha_secret'.
 */

return [
  // De / Para (el correo se envía con mail() nativo del servidor,
  // que ya tiene SPF y DKIM configurados en cPanel para este dominio)
  'from_email' => 'contacto@consueloflores.cl',
  'from_name'  => 'Web Consuelo Flores',
  'to_email'   => 'psi.consuelofloresv@gmail.com', // a dónde llegan los mensajes
  'subject'    => 'Nuevo mensaje desde consueloflores.cl',

  // Google reCAPTCHA v3 (deja "" para desactivar la verificación)
  'recaptcha_secret'    => 'PEGAR_SECRET_KEY_AQUI',
  'recaptcha_min_score' => 0.5, // 0.0 (bot) a 1.0 (humano); 0.5 es el estándar recomendado por Google
];
