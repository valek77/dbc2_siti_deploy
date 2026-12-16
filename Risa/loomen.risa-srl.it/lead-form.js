(function () {
  const ENDPOINT_URL = 'lead.php';

  const form = document.getElementById('leadForm') || document.getElementById('contatto-form');
  if (!form) return;

  const btnSubmit = document.getElementById('btnSubmit');
  const conferma = document.getElementById('conferma');
  const originalBtnText = btnSubmit ? btnSubmit.textContent : '';

  // Offerta: combo <select id="fOfferta"> se presente, altrimenti ?offerta=<id>.
  const offerSelect = document.getElementById('fOfferta');
  const offerParam = new URLSearchParams(window.location.search).get('offerta');

  // Preseleziono la combo dall'URL (fallback lato client: il server lo fa già).
  if (offerSelect && offerParam && /^\d+$/.test(offerParam.trim())) {
    offerSelect.value = offerParam.trim();
  }

  // ID offerta corrente (numerico) al momento dell'invio: prima la combo, poi l'URL.
  function currentOffertaId() {
    const raw = (offerSelect && offerSelect.value) ? offerSelect.value : offerParam;
    return raw && /^\d+$/.test(String(raw).trim()) ? parseInt(String(raw).trim(), 10) : null;
  }

  const validators = {
    fNome: v => v.trim().length >= 2 ? '' : 'Inserisci nome e cognome',
    fTel: v => /^3\d{8,9}$/.test(v.replace(/[\s.\-]/g, '').replace(/^(\+39|0039)/, '')) ? '' : 'Inserisci un cellulare valido (es. 3331234567)',
    fEmail: v => !v || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? '' : 'Email non valida'
  };

  const callbackConsent = form.elements.namedItem('consenso_ricontatto');
  const marketingConsent = form.elements.namedItem('consenso_marketing');
  let submitting = false;

  function canSubmit() {
    return !submitting && callbackConsent.checked && Object.keys(validators).every(id => {
      const field = document.getElementById(id);
      return !field || !validators[id](field.value);
    });
  }

  function refreshSubmit() {
    if (btnSubmit) btnSubmit.disabled = !canSubmit();
  }

  const telField = document.getElementById('fTel');
  if (telField) {
    telField.addEventListener('input', () => {
      const stripped = telField.value.replace(/^\s*\+\s*39\s*/, '');
      if (stripped !== telField.value) telField.value = stripped;
    });
  }

  Object.keys(validators).forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('input', () => {
      const msg = validators[id](el.value);
      const errBox = document.querySelector('[data-error-for="' + id + '"]');
      if (errBox) errBox.textContent = msg;
      refreshSubmit();
    });
  });
  form.addEventListener('change', refreshSubmit);
  refreshSubmit();

  // Messaggio per il visitatore in base alla risposta di lead.php / API.
  function leadErrorMessage(err) {
    const status = err && err.status;
    const data = (err && err.data) || {};
    const errors = data.errors || {};
    if (status === 422) {
      if (data.message === 'Telefono non valido.' || errors.telefono) return 'Inserisci un numero di cellulare valido (es. 3331234567).';
      if (errors.email) return 'Inserisci un indirizzo email valido.';
      if (errors.nome_cognome) return 'Inserisci nome e cognome.';
      return 'Non è stato possibile completare la richiesta. Controlla i dati inseriti.';
    }
    if (status === 429) return 'Troppe richieste in poco tempo. Riprova più tardi.';
    return 'Errore invio. Riprova tra qualche minuto.';
  }

  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (!canSubmit()) return;
    submitting = true;
    if (btnSubmit) {
      btnSubmit.textContent = 'Invio in corso...';
      btnSubmit.disabled = true;
    }
    try {
      const emailValue = form.email && form.email.value.trim();
      const payload = {
        nome_cognome: form.nome.value.trim(),
        email: emailValue || null,
        telefono: form.telefono.value.trim().replace(/\D/g, ''),
        landing_page_url: window.location.origin,
        offerta_id: currentOffertaId(),
        user_agent: navigator.userAgent,
        data_registrazione: new Date().toISOString(),
        // La casella obbligatoria comprende ricontatto e presa visione.
        consenso_0: callbackConsent.checked,
        consenso_1: callbackConsent.checked,
        consenso_2: marketingConsent.checked
      };

      const res = await fetch(ENDPOINT_URL, {
        method: 'POST',
        body: JSON.stringify(payload),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      });
      if (!res.ok) {
        const err = new Error('HTTP ' + res.status);
        err.status = res.status;
        try { err.data = await res.json(); } catch (_) {}
        throw err;
      }
      form.hidden = true;
      if (conferma) conferma.hidden = false;
    } catch (err) {
      submitting = false;
      if (btnSubmit) btnSubmit.textContent = originalBtnText || 'Invia';
      refreshSubmit();
      alert(leadErrorMessage(err));
    }
  });

  // Nessun banner "Richiesta per: ...": l'offerta è ora visibile e modificabile
  // nella combo <select id="fOfferta"> (preselezionata dall'ID in query string).
})();
