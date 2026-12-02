(function () {
  const ENDPOINT_URL = 'lead.php';

  const form = document.getElementById('leadForm') || document.getElementById('contatto-form');
  if (!form) return;

  const btnSubmit = document.getElementById('btnSubmit');
  const conferma = document.getElementById('conferma');
  const errorBox = document.getElementById('lead-error');
  let submitting = false;
  const originalBtnText = btnSubmit ? btnSubmit.textContent : '';

  // Campi configurabili per landing (data-campo="<chiave API>", generati da
  // _campi-form.php in base a campi_form di DBC2). I campi storici restano
  // fNome / fTel / fEmail.
  const extraFields = Array.from(form.querySelectorAll('[data-campo]'));

  const isRequired = el => el.dataset.obbligatorio === '1';
  const compact = v => v.replace(/\s+/g, '');
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  // Formato dei campi aggiuntivi (stesse regole della guida API; il server
  // verifica comunque, anche i caratteri di controllo di CF e P.IVA).
  const formatChecks = {
    nome: v => v.length >= 2 ? '' : 'Inserisci il nome',
    cognome: v => v.length >= 2 ? '' : 'Inserisci il cognome',
    telefono_fisso: v => /^\+?[\d ]+$/.test(v) && /^\d{6,20}$/.test(v.replace(/\D/g, '')) ? '' : 'Numero non valido (da 6 a 20 cifre)',
    codice_fiscale: v => /^[A-Z0-9]{16}$/i.test(compact(v)) ? '' : 'Il codice fiscale ha 16 caratteri',
    data_nascita: v => {
      const d = new Date(v + 'T00:00:00');
      if (isNaN(d)) return 'Data non valida';
      const adult = new Date();
      adult.setFullYear(adult.getFullYear() - 18);
      return d <= adult ? '' : 'Devi essere maggiorenne';
    },
    partita_iva: v => /^\d{11}$/.test(compact(v)) ? '' : 'La partita IVA ha 11 cifre',
    codice_fiscale_azienda: v => /^(\d{11}|[A-Z0-9]{16})$/i.test(compact(v)) ? '' : 'Inserisci 11 cifre oppure 16 caratteri',
    pec: v => EMAIL_RE.test(v) ? '' : 'Indirizzo PEC non valido',
    codice_sdi: v => /^[A-Z0-9]{7}$/i.test(compact(v)) ? '' : 'Il codice SDI ha 7 caratteri tra lettere e cifre'
  };

  const validators = {
    fNome: el => el.value.trim().length >= 2 ? '' : 'Inserisci nome e cognome',
    fTel: el => /^3\d{8,9}$/.test(el.value.replace(/[\s.\-]/g, '').replace(/^(\+39|0039)/, '')) ? '' : 'Inserisci un cellulare valido (es. 3331234567)',
    fEmail: el => {
      const v = el.value.trim();
      if (!v) return isRequired(el) ? 'Inserisci la tua email' : '';
      return EMAIL_RE.test(v) ? '' : 'Email non valida';
    }
  };
  extraFields.forEach(el => {
    validators[el.id] = () => {
      const v = el.value.trim();
      if (!v) return isRequired(el) ? 'Campo obbligatorio' : '';
      const check = formatChecks[el.dataset.campo];
      return check ? check(v) : '';
    };
  });

  function showFieldError(id, msg) {
    const box = document.querySelector('[data-error-for="' + id + '"]');
    if (box) box.textContent = msg;
  }

  function getCommercialConsent() {
    return form.consenso_commerciale || form.consenso_ricontatto || null;
  }

  function refreshSubmit() {
    if (!btnSubmit) return;
    const allFieldsOk = Object.keys(validators).every(id => {
      const el = document.getElementById(id);
      return !el || !validators[id](el);
    });
    // I consensi possono essere nascosti dalla landing (mostra_consenso_*): un
    // consenso ASSENTE nel DOM non è obbligatorio; se PRESENTE deve essere spuntato.
    // Il marketing non è mai obbligatorio.
    const commercial = getCommercialConsent();
    const consensiOk = (!commercial || commercial.checked) && (!form.consenso_privacy || form.consenso_privacy.checked);
    btnSubmit.disabled = submitting || !(allFieldsOk && consensiOk);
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
    const onEdit = () => {
      showFieldError(id, validators[id](el));
      refreshSubmit();
    };
    el.addEventListener('input', onEdit);
    if (el.tagName === 'SELECT') el.addEventListener('change', onEdit);
  });
  form.addEventListener('change', refreshSubmit);

  // ID del campo del form per una chiave dell'API (per mostrare gli errori 422).
  function fieldIdFor(key) {
    if (key === 'nome_cognome') return 'fNome';
    if (key === 'telefono') return 'fTel';
    if (key === 'email') return 'fEmail';
    const el = form.querySelector('[data-campo="' + key + '"]');
    return el ? el.id : null;
  }

  // Messaggio per il visitatore in base alla risposta di lead.php / API.
  function leadErrorMessage(err) {
    const status = err && err.status;
    const data = (err && err.data) || {};
    const errors = data.errors || {};
    if (status === 422) {
      if (data.message === 'Telefono non valido.' || errors.telefono) {
        const msg = 'Inserisci un numero di cellulare valido (es. 3331234567).';
        showFieldError('fTel', msg);
        return msg;
      }
      if (errors.email) {
        showFieldError('fEmail', 'Email non valida');
        return 'Inserisci un indirizzo email valido.';
      }
      if (errors.nome_cognome && document.getElementById('fNome')) {
        showFieldError('fNome', 'Inserisci nome e cognome');
        return 'Inserisci nome e cognome.';
      }
      // Campi configurabili: messaggio dell'API sotto il campo interessato.
      let first = '';
      Object.keys(errors).forEach(key => {
        const msg = Array.isArray(errors[key]) ? String(errors[key][0] || '') : String(errors[key] || '');
        const id = fieldIdFor(key);
        if (msg && id) {
          showFieldError(id, msg);
          if (!first) first = msg;
        }
      });
      return first || 'Non è stato possibile completare la richiesta. Controlla i dati inseriti.';
    }
    if (status === 429) return 'Troppe richieste in poco tempo. Riprova più tardi.';
    return 'Errore invio. Riprova tra qualche minuto.';
  }

  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (submitting || btnSubmit.disabled) return;
    submitting = true;
    errorBox.hidden = true;
    if (btnSubmit) {
      btnSubmit.textContent = 'Invio in corso...';
      btnSubmit.disabled = true;
    }
    try {
      const commercial = getCommercialConsent();
      const nomeEl = document.getElementById('fNome');
      const emailEl = document.getElementById('fEmail');
      const emailValue = emailEl && emailEl.value.trim();
      const payload = {
        email: emailValue || null,
        telefono: telField.value.trim().replace(/[^\d+]/g, '').replace(/^(\+39|0039)/, ''),
        consenso_0: !!(commercial && commercial.checked),
        consenso_1: !!(form.consenso_privacy && form.consenso_privacy.checked),
        consenso_2: !!(form.consenso_marketing && form.consenso_marketing.checked)
      };
      // Landing con nome + cognome al posto di nome_cognome: fNome non c'è.
      if (nomeEl) payload.nome_cognome = nomeEl.value.trim();
      extraFields.forEach(el => {
        const v = el.value.trim();
        if (v) payload[el.dataset.campo] = v;
      });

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
      if (conferma) {
        conferma.hidden = false;
        conferma.focus();
      }
    } catch (err) {
      if (btnSubmit) {
        btnSubmit.textContent = originalBtnText || 'Invia';
        submitting = false;
        refreshSubmit();
      }
      errorBox.textContent = leadErrorMessage(err);
      errorBox.hidden = false;
    }
  });

  refreshSubmit();
})();
