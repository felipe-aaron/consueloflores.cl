# Sitio web — Consuelo Flores Valenzuela (Psicóloga Clínica)

Sitio estático (HTML + CSS + JS, sin dependencias). Rápido, seguro y fácil de
publicar en cualquier hosting o servicio gratuito.

## 📁 Estructura

```
consuelo-flores-web/
├── index.html          # Inicio
├── sobre-mi.html       # Sobre mí
├── servicios.html      # Servicios + aranceles
├── faq.html            # Preguntas frecuentes
├── contacto.html       # Contacto + formulario
├── blog/index.html     # Blog (estructura base)
├── 404.html            # Página de error
├── robots.txt          # Para Google
├── sitemap.xml         # Mapa del sitio (SEO)
└── assets/
    ├── css/styles.css  # Estilos
    ├── js/main.js      # ⭐ Configuración central (datos de contacto/agenda)
    └── img/            # Imágenes (favicon ya incluido)
```

## ✅ Datos ya integrados
- Nombre, título (Psicóloga Clínica-Comunitaria, U. Diego Portales)
- Bio, especialidades, enfoque psicodinámico centrado en el vínculo
- Formación (psiquiatría de adultos, TEA, ADOS-2, IVADEC, magíster en curso UNAB), 7 años de experiencia
- Atención online y presencial (sin mencionar ubicación ni aranceles públicamente)
- Botón "Agendar hora" → abre WhatsApp directamente · LinkedIn enlazado
- Formulario para pacientes de atenciones anteriores (CRS Puente Alto, CDT Hospital Barros Luco), con carga diferida al hacer clic

## ✏️ Qué falta / cómo personalizar

### 1. Fotos (opcional) — carpeta `assets/img/`
El sitio funciona sin fotos (muestra un recuadro de marcador). Para agregar una,
sube la imagen a `assets/img/` y reemplaza el bloque
`<div class="placeholder-img">...</div>` por
`<img src="assets/img/perfil.jpg" alt="Consuelo Flores Valenzuela, psicóloga clínica" />`
en `index.html` y `sobre-mi.html`. Recomendado: `perfil.jpg`, `sobre-mi.jpg` y
`portada.jpg` (1200×630, para compartir en redes; recuerda volver a activar la
etiqueta `og:image` en `index.html` si la agregas).

### 2. Contacto directo — `assets/js/main.js`
Teléfono, WhatsApp y email están configurados en el bloque `SITE`. El botón
"Agendar hora" en todo el sitio, el WhatsApp flotante y el formulario de
contacto se arman automáticamente a partir de estos datos.

```js
const SITE = {
  formAntiguos: "https://docs.google.com/forms/d/...">, // formulario pacientes antiguos
  telefono:  "+569 2753 7827",
  whatsapp:  "56927537827",  // solo dígitos con código país
  email:     "psi.consuelofloresv@gmail.com",
  linkedin:  "https://www.linkedin.com/in/consuelo-flores-valenzuela-419229213/",
  ...
};
```

### 3. Formulario de contacto (envío real por SMTP) — `contacto.php`
El formulario de `contacto.html` envía los datos por POST a `contacto.php`,
que se conecta directamente por SMTP (sin librerías externas, funciona con
cualquier proveedor) y entrega el correo a `psi.consuelofloresv@gmail.com`.

1. Una vez contratado el hosting de `consueloflores.cl`, crea una casilla de
   correo del dominio desde su panel (ej. `contacto@consueloflores.cl`).
2. El panel mostrará los datos SMTP ("Configuración del cliente de correo"):
   servidor, puerto y si es TLS o SSL.
3. Copia `config.sample.php` como `config.php` (no se sube a git) y pega ahí
   esos datos reales — no requiere contraseña de aplicación, solo la clave
   de la casilla.

⚠️ **Esto requiere un hosting con soporte PHP** (Opción C más abajo). Netlify y
GitHub Pages no ejecutan PHP — si el sitio se publica ahí, el formulario de
contacto no funcionará (solo seguirían funcionando WhatsApp y el formulario de
pacientes antiguos, que son externos).

### 4. Testimonios y blog
Cuando Consuelo tenga opiniones, se pueden agregar a la sección de testimonios.
El blog está como estructura base para ir publicando artículos.

## 🌐 Publicar el sitio (recomendaciones)

**Opción A — Hosting tradicional / cPanel (necesario para el formulario de contacto)**
Sube los archivos por FTP a `public_html`, incluyendo `contacto.php` y tu
`config.php` con las credenciales reales (nunca subas `config.php` a git).

**Opción B — Netlify (gratis, pero sin formulario de contacto propio)**
1. Entra a https://app.netlify.com → "Add new site" → "Deploy manually".
2. Arrastra la carpeta `consuelo-flores-web` completa.
3. Listo: queda online en una URL `*.netlify.app`. Luego puedes conectar tu dominio.

**Opción C — GitHub Pages (gratis, mismas limitaciones que Netlify)**
1. Crea un repositorio y sube estos archivos.
2. Settings → Pages → Branch `main` / carpeta raíz.

## 🏷️ Dominio sugerido
Para SEO y marca personal, un dominio propio funciona mejor que un subdominio.
Opciones (registrar en NIC Chile https://www.nic.cl o un proveedor como
GoDaddy/Hostinger):
- `consueloflores.cl`
- `psconsueloflores.cl`
- `consueloflorespsicologa.cl`

Tras comprar el dominio, apúntalo al hosting elegido (Netlify/GitHub Pages
tienen instrucciones para conectar dominios personalizados con HTTPS gratis).

> Recuerda actualizar `sitemap.xml`, `robots.txt` y las etiquetas `canonical` /
> `og:url` con tu dominio definitivo (hoy usan `www.consueloflores.cl` como ejemplo).

## 📈 Para aparecer en Google
1. Publica el sitio con el dominio definitivo.
2. Registra el sitio en **Google Search Console** (https://search.google.com/search-console) y envía el `sitemap.xml`.
3. Crea/optimiza un perfil de **Google Business Profile** (Perfil de Empresa) para búsquedas locales.
4. Mantén el blog con artículos nuevos: ayuda mucho al posicionamiento.
