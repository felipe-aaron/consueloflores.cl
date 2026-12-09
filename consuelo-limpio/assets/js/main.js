/* =========================================================
   Configuración central del sitio
   👉 EDITA SOLO ESTE BLOQUE para cambiar datos en todo el sitio.
   ========================================================= */
const SITE = {
  // Formulario para pacientes de lugares de atención anteriores
  formAntiguos: "https://docs.google.com/forms/d/e/1FAIpQLSc1JQcLE9AMgsh1IJ85RdztaLJGC5ZLp3tBP1Jb59MCrdZR8g/viewform",
  // Contacto directo (deja "" para ocultar el elemento en el sitio)
  telefono:  "+569 2753 7827",                         // agrega si Consuelo quiere mostrar teléfono
  whatsapp:  "56927537827",                             // solo dígitos con código país, ej: 56912345678
  email:     "psi.consuelofloresv@gmail.com",           // agrega un correo de contacto si lo desea
  // Redes sociales (deja "" para ocultar)
  instagram: "",
  facebook:  "",
  linkedin:  "https://www.linkedin.com/in/consuelo-flores-valenzuela-419229213/",
  // Mensaje pre-cargado de WhatsApp
  waMensaje: "Hola Consuelo, me gustaría agendar una sesión de terapia."
};

/* ---------------------------------------------------------
   No es necesario editar nada bajo esta línea.
   --------------------------------------------------------- */
(function () {
  const waLink = `https://wa.me/${SITE.whatsapp}?text=${encodeURIComponent(SITE.waMensaje)}`;

  const hide = el => { const li = el.closest("li"); (li || el).style.display = "none"; };

  function applyConfig() {
    // Enlaces de agendar y WhatsApp (se ocultan si no hay número)
    document.querySelectorAll("[data-book], [data-wa]").forEach(el => {
      if (SITE.whatsapp) { el.setAttribute("href", waLink); el.setAttribute("target", "_blank"); el.setAttribute("rel", "noopener"); }
      else hide(el);
    });
    // Teléfono
    document.querySelectorAll("[data-tel]").forEach(el => {
      if (SITE.telefono) { el.setAttribute("href", "tel:" + SITE.telefono.replace(/\s/g, "")); if (el.dataset.tel === "text") el.textContent = SITE.telefono; }
      else hide(el);
    });
    // Email
    document.querySelectorAll("[data-email]").forEach(el => {
      if (SITE.email) { el.setAttribute("href", "mailto:" + SITE.email); if (el.dataset.email === "text") el.textContent = SITE.email; }
      else hide(el);
    });
    // Redes
    const setSocial = (sel, url) => {
      document.querySelectorAll(sel).forEach(el => {
        if (url) { el.setAttribute("href", url); el.setAttribute("target", "_blank"); el.setAttribute("rel", "noopener"); }
        else { el.style.display = "none"; }
      });
    };
    setSocial("[data-ig]", SITE.instagram);
    setSocial("[data-fb]", SITE.facebook);
    setSocial("[data-li]", SITE.linkedin);
  }

  function navToggle() {
    const btn = document.querySelector(".nav__toggle");
    const links = document.querySelector(".nav__links");
    if (btn && links) btn.addEventListener("click", () => links.classList.toggle("open"));
  }

  function setYear() {
    const y = document.querySelector("[data-year]");
    if (y) y.textContent = new Date().getFullYear();
  }

  // reCAPTCHA v3 (invisible). Deja "" para desactivarlo sin tocar más código.
  const RECAPTCHA_SITE_KEY = "6LeqxkIuAAAAACOxX74PwqG27Z6ZXI3pYRHEJrzK";

  function contactForm() {
    const form = document.querySelector("#contact-form");
    if (!form) return;
    const msg = form.querySelector("#form-msg");
    const showMsg = (texto, ok) => {
      if (!msg) { alert(texto); return; }
      msg.textContent = texto;
      msg.className = "form-msg show " + (ok ? "ok" : "err");
    };
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;
      showMsg("Enviando…", true);

      const enviar = (token) => {
        const formData = new FormData(form);
        if (token) formData.set("g-recaptcha-response", token);
        fetch(form.getAttribute("action"), {
          method: "POST",
          headers: { "X-Requested-With": "XMLHttpRequest", "Accept": "application/json" },
          body: formData
        })
          .then(r => r.json())
          .then(res => {
            if (res.ok) { showMsg(res.mensaje || "Gracias, recibí tu mensaje.", true); form.reset(); }
            else showMsg(res.mensaje || "No pudimos enviar el correo. Intenta por WhatsApp.", false);
          })
          .catch(() => showMsg("Hubo un problema de conexión. Intenta por WhatsApp.", false))
          .finally(() => { if (submitBtn) submitBtn.disabled = false; });
      };

      if (window.grecaptcha && RECAPTCHA_SITE_KEY) {
        grecaptcha.ready(() => {
          grecaptcha.execute(RECAPTCHA_SITE_KEY, { action: "contacto" }).then(enviar).catch(() => enviar(null));
        });
      } else {
        enviar(null);
      }
    });
  }

  function formAntiguos() {
    const btn = document.querySelector("#form-antiguos-btn");
    const container = document.querySelector("#form-antiguos");
    if (!btn || !container) return;
    btn.addEventListener("click", () => {
      const iframe = document.createElement("iframe");
      iframe.src = SITE.formAntiguos + "?embedded=true";
      iframe.width = "100%";
      iframe.height = "1400";
      iframe.setAttribute("frameborder", "0");
      iframe.setAttribute("marginheight", "0");
      iframe.setAttribute("marginwidth", "0");
      container.replaceChildren(iframe);
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    applyConfig(); navToggle(); setYear(); contactForm(); formAntiguos();
  });
})();
