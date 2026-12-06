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

## ✅ Datos ya integrados (desde el perfil de Horaria)
- Nombre, título (Psicóloga Clínica-Comunitaria, U. Diego Portales)
- Bio, especialidades, enfoques (narrativo / sistémico / psicodinámico)
- Formación (psiquiatría de adultos, TEA, ADOS-2, IVADEC), 7 años de experiencia
- Ubicación: Puente Alto · Atención online y presencial
- Precios: $35.000 online / $40.000 presencial (60 min)
- Botón "Agendar" → reserva directa en Horaria · LinkedIn enlazado

## ✏️ Qué falta / cómo personalizar

### 1. Fotos (opcional) — carpeta `assets/img/`
El sitio funciona sin fotos (muestra un recuadro de marcador). Para agregar una,
sube la imagen a `assets/img/` y reemplaza el bloque
`<div class="placeholder-img">...</div>` por
`<img src="assets/img/perfil.jpg" alt="Consuelo Flores Valenzuela, psicóloga clínica" />`
en `index.html` y `sobre-mi.html`. Recomendado: `perfil.jpg`, `sobre-mi.jpg` y
`portada.jpg` (1200×630, para compartir en redes; recuerda volver a activar la
etiqueta `og:image` en `index.html` si la agregas).

### 2. Contacto directo (opcional) — `assets/js/main.js`
Teléfono, WhatsApp y email están **vacíos a propósito** (no estaban en Horaria).
Si Consuelo quiere mostrarlos, complétalos en el bloque `SITE` y aparecen
automáticamente; el WhatsApp flotante y el formulario se activan solos. Si se
dejan vacíos, el sitio funciona perfecto agendando por Horaria.

```js
const SITE = {
  horaria:   "https://www.horaria.cl/citas/booking/0GZJhaeL4JAwDYip3JuA", // ya configurado
  telefono:  "",            // opcional
  whatsapp:  "",            // opcional (solo dígitos, ej: 56912345678)
  email:     "",            // opcional
  linkedin:  "https://www.linkedin.com/in/consuelo-flores-valenzuela-419229213/",
  ...
};
```

### 3. Testimonios y blog
Cuando Consuelo tenga opiniones, se pueden agregar a la sección de testimonios.
El blog está como estructura base para ir publicando artículos.

## 🌐 Publicar el sitio (recomendaciones)

**Opción A — Gratis y simple (recomendada): Netlify**
1. Entra a https://app.netlify.com → "Add new site" → "Deploy manually".
2. Arrastra la carpeta `consuelo-flores-web` completa.
3. Listo: queda online en una URL `*.netlify.app`. Luego puedes conectar tu dominio.

**Opción B — GitHub Pages (gratis)**
1. Crea un repositorio y sube estos archivos.
2. Settings → Pages → Branch `main` / carpeta raíz.

**Opción C — Hosting tradicional / cPanel**
Sube los archivos por FTP a la carpeta `public_html`.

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
