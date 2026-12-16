<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Contatti';
$pageDescription = 'Contatta ' . $brandName . ' per una consulenza gratuita sulle offerte luce e gas.';
$headerOverHero = true;
include __DIR__ . '/header.php';

// Offerta eventualmente preselezionata via ?offerta=<id> (link da tariffe.php).
$preselOffertaId = isset($_GET['offerta']) ? trim((string) $_GET['offerta']) : '';
?>

<main class="contact-page">
  <!-- HERO -->
  <section class="page-hero brand-hero" aria-labelledby="contact-title">
    <div class="inner">
      <img class="brand-hero-logo" src="loomen-logo-bianco.webp" alt="Loomen — l’energia in persona" width="660" height="194" fetchpriority="high">
      <h1 id="contact-title">Parliamo della tua bolletta</h1>
      <p>Hai una domanda su luce, gas o sulle offerte Loomen? Lasciaci i tuoi recapiti e parlane con un consulente.</p>
      <a class="btn-primary brand-hero-cta" href="#form">Vai al modulo <span aria-hidden="true">↓</span></a>
    </div>
  </section>

  <!-- CONTACT BODY -->
  <section class="section contact-section" aria-labelledby="contact-form-title">
    <div class="container">
      <div class="contact-wrapper" id="form">
        <!-- FORM -->
        <div class="contact-form-card">
          <h2 id="contact-form-title">Richiedi una consulenza gratuita</h2>
          <p class="sub">Compila il modulo per chiedere di essere ricontattato entro 7 giorni.</p>

            <form id="leadForm" method="POST" novalidate>
              <?php if (!empty($OFFERTE)): ?>
              <div class="form-group">
                <label class="form-label" for="fOfferta">Offerta di interesse</label>
                <select class="form-input" id="fOfferta" name="offerta">
                  <option value="">Seleziona un'offerta (facoltativo)</option>
                  <?php foreach ($OFFERTE as $o): ?>
                  <option value="<?= e($o['id']) ?>"<?= ($preselOffertaId !== '' && (string) $o['id'] === $preselOffertaId) ? ' selected' : '' ?>><?= e($o['nome']) ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="field-error" data-error-for="fOfferta"></div>
              </div>
              <?php endif; ?>

              <div class="form-group">
                <label class="form-label" for="fNome">Nome e Cognome *</label>
                <input class="form-input" id="fNome" name="nome" type="text" placeholder="Mario Rossi" required>
                <div class="field-error" data-error-for="fNome"></div>
              </div>

              <div class="form-group">
                <label class="form-label" for="fTel">Telefono *</label>
                <input class="form-input" id="fTel" name="telefono" type="tel" placeholder="333 1234567" required pattern="[0-9 +]{8,}">
                <div class="field-error" data-error-for="fTel"></div>
              </div>

              <div class="form-group">
                <label class="form-label" for="fEmail">Email</label>
                <input class="form-input" id="fEmail" name="email" type="email" placeholder="mario.rossi@email.it">
                <div class="field-error" data-error-for="fEmail"></div>
              </div>

              <div class="form-group" style="margin-top: 28px;">
                <label class="consent-label">
                  <input type="checkbox" name="consenso_ricontatto" required>
                  <span><strong>Richiesta di ricontatto — obbligatoria</strong><br>
                    Ho preso visione dell’<a href="privacy-policy.php" target="_blank" rel="noopener" style="text-decoration: underline;">informativa sul trattamento dei dati personali</a>, dichiaro di essere l’intestatario o il legittimo utilizzatore del numero fornito, di essere maggiorenne e di essere a conoscenza delle sanzioni previste dalla vigente normativa in caso di rilascio di dichiarazioni mendaci e chiedo di essere ricontattato da Loomen Energia S.p.A. entro 7 giorni per ricevere assistenza e informazioni sul servizio offerto.
                  </span>
                </label>

                <label class="consent-label">
                  <input type="checkbox" name="consenso_marketing">
                  <span><strong>Consenso marketing — facoltativa</strong><br>
                    Esprimo il consenso a ricevere comunicazioni promozionali e di marketing relative a prodotti e servizi di Loomen Energia, anche successivamente al ricontatto effettuato entro 7 giorni.
                  </span>
                </label>
              </div>

              <div class="form-note" style="font-size: 12px; color: var(--muted); margin-top: 16px; line-height: 1.4;">
                * Campi obbligatori.
              </div>

              <button type="submit" class="btn-primary" id="btnSubmit" disabled style="width: 100%; padding: 17px; font-size: 16px; margin-top: 24px;">
                Invia richiesta
                <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </button>
            </form>

            <div id="conferma" hidden style="text-align: center; padding: 32px 0; margin-top: 20px; background: #ECFDF5; border: 1px solid #6EE7B7; border-radius: var(--r-md); color: #065F46;">
              <div style="font-size: 56px; margin-bottom: 12px;">✅</div>
              <strong style="font-size: 17px;">Richiesta inviata con successo!</strong>
              <p style="margin: 8px 0 0; font-size: 14.5px;">Un nostro consulente ti contatterà.</p>
            </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php
$pageScripts = <<<'HTML'
  <script src="lead-form.js"></script>
HTML;
include __DIR__ . '/footer.php';
?>
