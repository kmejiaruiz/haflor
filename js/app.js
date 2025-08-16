// js/app.js
// Validación y lógica UI para index.php (versión completa y robusta)
document.addEventListener("DOMContentLoaded", function () {
  // --- Helpers ---
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) =>
    Array.from(root.querySelectorAll(selector));
  const safeText = (s) => (s == null ? "" : String(s));

  function exists(el) {
    return !!el;
  }

  // Debounce util (para input preview)
  function debounce(fn, wait = 150) {
    let t;
    return (...args) => {
      clearTimeout(t);
      t = setTimeout(() => fn(...args), wait);
    };
  }

  // --- Elementos principales (con comprobación) ---
  const actionEl = $("#action");
  const form = $("#commandForm");
  const serverResultArea = $("#serverResultArea");
  const copyCmdServer = $("#copyCmdServer");

  const fields = {
    add: $("#field-add"),
    commit: $("#field-commit"),
    push: $("#field-push"),
    clone: $("#field-clone"),
  };

  // Si algún elemento crítico falta, abortar con mensaje en consola
  if (!form) {
    console.error(
      "js/app.js: form #commandForm no encontrado. Asegúrate de incluir este script en la página correcta."
    );
    return;
  }
  if (!actionEl) {
    console.error("js/app.js: select #action no encontrado.");
  }

  // --- Mostrar/ocultar campos según acción ---
  function showFieldFor(value) {
    Object.values(fields).forEach((f) => {
      if (f) f.style.display = "none";
    });
    if (fields[value]) fields[value].style.display = "";
  }

  // Inicial (si existe)
  if (actionEl) showFieldFor(actionEl.value);

  if (actionEl) {
    actionEl.addEventListener("change", (e) => {
      showFieldFor(e.target.value);
    });
  }

  // --- Server result helpers ---
  function hideServerResult() {
    if (serverResultArea) serverResultArea.style.display = "none";
  }
  function showServerResult() {
    if (serverResultArea) serverResultArea.style.display = "";
  }

  // --- Copy helper ---
  async function copyText(text) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch (err) {
      // Fallback: seleccionar texto en un textarea temporal
      try {
        const ta = document.createElement("textarea");
        ta.value = text;
        ta.style.position = "fixed";
        ta.style.left = "-9999px";
        document.body.appendChild(ta);
        ta.select();
        document.execCommand("copy");
        document.body.removeChild(ta);
        return true;
      } catch (e) {
        return false;
      }
    }
  }

  // --- Copiar comando generado por el servidor (si existe) ---
  if (copyCmdServer && $("#cmdTextServer")) {
    copyCmdServer.addEventListener("click", async (ev) => {
      const text = $("#cmdTextServer").innerText.trim();
      if (!text) return;
      const ok = await copyText(text);
      if (ok) {
        copyCmdServer.innerText = "Copiado";
        setTimeout(() => {
          copyCmdServer.innerHTML = '<i class="bi bi-clipboard"></i> Copiar';
        }, 1400);
      } else {
        alert(
          "No se pudo copiar automáticamente. Selecciona el texto y cópialo manualmente."
        );
      }
    });
  }

  // --- Área de vista previa cliente (se crea dinámicamente) ---
  let previewBox = $("#clientPreview");
  if (!previewBox) {
    previewBox = document.createElement("div");
    previewBox.className = "mt-3";
    previewBox.id = "clientPreview";
    // Insert after the last form control (append is safe)
    form.appendChild(previewBox);
  }

  function renderPreview(cmd) {
    previewBox.innerHTML = `
      <div class="small text-muted">Vista previa del comando:</div>
      <div class="d-flex gap-2 align-items-start mt-1">
        <div class="flex-grow-1 cmd-box"><code id="cmdTextClient">${cmd}</code></div>
        <div><button id="copyCmdClient" class="btn btn-outline-secondary"><i class="bi bi-clipboard"></i> Copiar</button></div>
      </div>
    `;
    const copyClientBtn = $("#copyCmdClient");
    if (copyClientBtn) {
      copyClientBtn.addEventListener("click", async () => {
        const t = $("#cmdTextClient").innerText.trim();
        const ok = await copyText(t);
        if (ok) {
          copyClientBtn.innerText = "Copiado";
          setTimeout(() => {
            copyClientBtn.innerHTML = '<i class="bi bi-clipboard"></i> Copiar';
          }, 1200);
        } else {
          alert(
            "No se pudo copiar automáticamente. Selecciona y copia manualmente."
          );
        }
      });
    }
  }

  // --- Construir comando en base a campos actuales ---
  function buildCommandFromFields() {
    const act = actionEl && actionEl.value ? actionEl.value : "";
    let cmd = "";
    if (act === "add") {
      const tEl = $("#target");
      const t = tEl && tEl.value.trim() ? tEl.value.trim() : ".";
      cmd = `git add ${t}`;
    } else if (act === "commit") {
      const mEl = $("#message");
      const m = mEl && mEl.value.trim() ? mEl.value.trim() : "mensaje";
      // escapar comillas simples para la vista previa
      const mEsc = m.replace(/'/g, "\\'");
      cmd = `git commit -m '${mEsc}'`;
    } else if (act === "push") {
      const r =
        $("#remote") && $("#remote").value.trim()
          ? $("#remote").value.trim()
          : "origin";
      const b =
        $("#branch") && $("#branch").value.trim()
          ? $("#branch").value.trim()
          : "main";
      cmd = `git push ${r} ${b}`;
    } else if (act === "status") {
      cmd = "git status";
    } else if (act === "clone") {
      const repo =
        $("#repo") && $("#repo").value.trim()
          ? $("#repo").value.trim()
          : "https://...";
      cmd = `git clone ${repo}`;
    }
    return cmd;
  }

  const debouncedPreview = debounce(() => {
    const cmd = buildCommandFromFields();
    if (cmd) renderPreview(cmd);
    else previewBox.innerHTML = "";
  }, 120);

  // Trigger preview on input changes
  form.addEventListener("input", debouncedPreview);

  // Also trigger on load to show initial preview
  debouncedPreview();

  // --- Examples rápidos (si existen los botones) ---
  const exampleAdd = $("#exampleAdd");
  const exampleCommit = $("#exampleCommit");
  const examplePush = $("#examplePush");
  if (exampleAdd) {
    exampleAdd.addEventListener("click", () => {
      if (actionEl) actionEl.value = "add";
      showFieldFor("add");
      const tgt = $("#target");
      if (tgt) tgt.value = ".";
      renderPreview("git add .");
      hideServerResult();
      $("#target")?.focus();
    });
  }
  if (exampleCommit) {
    exampleCommit.addEventListener("click", () => {
      if (actionEl) actionEl.value = "commit";
      showFieldFor("commit");
      const msg = $("#message");
      if (msg) msg.value = "Init";
      renderPreview("git commit -m 'Init'");
      hideServerResult();
      $("#message")?.focus();
    });
  }
  if (examplePush) {
    examplePush.addEventListener("click", () => {
      if (actionEl) actionEl.value = "push";
      showFieldFor("push");
      $("#remote") && ($("#remote").value = "origin");
      $("#branch") && ($("#branch").value = "main");
      renderPreview("git push origin main");
      hideServerResult();
      $("#branch")?.focus();
    });
  }

  // --- Reset / limpiar (botón) ---
  const resetBtn = $("#resetBtn");
  if (resetBtn) {
    resetBtn.addEventListener("click", () => {
      form.reset();
      if (actionEl) showFieldFor(actionEl.value);
      previewBox.innerHTML = "";
      // limpiar clases de validación
      $$(".is-invalid").forEach((el) => el.classList.remove("is-invalid"));
      hideServerResult();
    });
  }

  // --- Validación cliente en submit (se mantiene validación servidor) ---
  form.addEventListener("submit", (ev) => {
    let valid = true;
    // nombre
    const nameEl = $("#name");
    if (!nameEl || nameEl.value.trim() === "") {
      if (nameEl) nameEl.classList.add("is-invalid");
      valid = false;
    } else if (nameEl) {
      nameEl.classList.remove("is-invalid");
    }

    const act = actionEl ? actionEl.value : "";
    if (act === "add") {
      const target = $("#target");
      if (!target || target.value.trim() === "") {
        target && target.classList.add("is-invalid");
        valid = false;
      } else target && target.classList.remove("is-invalid");
    } else if (act === "commit") {
      const message = $("#message");
      if (!message || message.value.trim() === "") {
        message && message.classList.add("is-invalid");
        valid = false;
      } else message && message.classList.remove("is-invalid");
    } else if (act === "clone") {
      const repo = $("#repo");
      if (!repo || repo.value.trim() === "") {
        repo && repo.classList.add("is-invalid");
        valid = false;
      } else repo && repo.classList.remove("is-invalid");
    }

    if (!valid) {
      ev.preventDefault();
      ev.stopPropagation();
      // Scroll to first invalid element for better UX
      const firstInvalid = document.querySelector(".is-invalid");
      if (firstInvalid)
        firstInvalid.scrollIntoView({ behavior: "smooth", block: "center" });
      return false;
    }

    // Dejar que el formulario se envíe al servidor
    // Antes de enviar podemos mostrar un pequeño indicador (opcional)
    if (exists(serverResultArea)) {
      // ocultar el resultado anterior para que el servidor lo reemplace
      hideServerResult();
    }
    return true;
  });

  // --- Quiz client-side: asegura que responda todas las preguntas antes de enviar ---
  const quizForm = $("#quizForm");
  if (quizForm) {
    quizForm.addEventListener("submit", (e) => {
      const q1 = document.querySelector('input[name="q1"]:checked');
      const q2 = document.querySelector('input[name="q2"]:checked');
      const q3 = document.querySelector('input[name="q3"]:checked');
      if (!q1 || !q2 || !q3) {
        e.preventDefault();
        alert(
          "Por favor responde todas las preguntas antes de enviar el quiz."
        );
        const first = q1 || q2 || q3;
        first && first.scrollIntoView({ behavior: "smooth", block: "center" });
      }
    });
  }

  // --- Mejoras de accesibilidad / UX: tecla Enter para copiar preview ---
  document.addEventListener("keydown", (ev) => {
    // ctrl+shift+c copia el preview si existe
    if (ev.ctrlKey && ev.shiftKey && ev.key.toLowerCase() === "c") {
      const clientCmd = $("#cmdTextClient");
      const serverCmd = $("#cmdTextServer");
      const text = clientCmd
        ? clientCmd.innerText.trim()
        : serverCmd
        ? serverCmd.innerText.trim()
        : "";
      if (text) {
        ev.preventDefault();
        copyText(text).then((ok) => {
          if (ok) {
            // feedback sencillo
            const flash = document.createElement("div");
            flash.className =
              "position-fixed top-0 end-0 m-3 p-2 bg-success text-white rounded";
            flash.innerText = "Comando copiado";
            document.body.appendChild(flash);
            setTimeout(() => flash.remove(), 1200);
          } else {
            alert("No se pudo copiar automáticamente.");
          }
        });
      }
    }
  });

  // --- Si hay un resultado del servidor visible al cargar la página, darle funcionalidad de copiado también ---
  if (serverResultArea && serverResultArea.offsetParent !== null) {
    // serverResultArea está visible
    const btn = $("#copyCmdServer");
    if (btn) {
      btn.addEventListener("click", async () => {
        const txtEl = $("#cmdTextServer");
        if (!txtEl) return;
        const ok = await copyText(txtEl.innerText.trim());
        if (ok) {
          btn.innerText = "Copiado";
          setTimeout(() => {
            btn.innerHTML = '<i class="bi bi-clipboard"></i> Copiar';
          }, 1400);
        } else {
          alert("No se pudo copiar automáticamente. Copia manualmente.");
        }
      });
    }
  }

  // --- Fin DOMContentLoaded ---
});
