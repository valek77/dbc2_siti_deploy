<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Richiedi l’attivazione';
$pageDescription = 'Lascia i recapiti del referente aziendale per avviare la richiesta di attivazione del telepedaggio.';
include __DIR__ . '/header.php';
?>
<main class="contact">
  <div class="wrap contact-grid">
    <div>
      <p class="eyebrow">Telepedaggio per aziende</p>
      <h1>Richiedi <em>l’attivazione.</em></h1>
      <p class="lede">Lascia i recapiti del referente della tua azienda. Ti ricontatteremo per capire quali veicoli usi e illustrarti i prossimi passaggi.</p>
<?php if ($siteCompany['email_supporto'] !== '') { ?>
      <p>Per informazioni, scrivi a <a href="mailto:<?= $siteCompany['email_supporto'] ?>"><?= $siteCompany['email_supporto'] ?></a>.</p>
<?php } ?>
    </div>
    <section class="form-panel" aria-labelledby="referente">
      <h2 id="referente">Dati del referente</h2>
      <p class="form-note">I campi con * sono obbligatori.</p>
      <form id="leadForm" action="lead.php" method="post" novalidate>
        <div class="form-group">
          <label for="fNome">Nome e cognome *</label>
          <input id="fNome" name="nome" autocomplete="name" required aria-describedby="errore-nome">
          <div class="field-error" id="errore-nome" data-error-for="fNome"></div>
        </div>
        <div class="form-group">
          <label for="fTel">Cellulare *</label>
          <input id="fTel" name="telefono" type="tel" autocomplete="tel" required aria-describedby="errore-tel">
          <div class="field-error" id="errore-tel" data-error-for="fTel"></div>
        </div>
        <div class="form-group">
          <label for="fEmail">Email di lavoro</label>
          <input id="fEmail" name="email" type="email" autocomplete="email" aria-describedby="errore-email">
          <div class="field-error" id="errore-email" data-error-for="fEmail"></div>
        </div>
        <div class="consents">
          <label><input type="checkbox" name="consenso_privacy" required><span>Dichiaro di aver letto l’<a href="privacy-policy.php">informativa privacy</a>. *</span></label>
          <label><input type="checkbox" name="consenso_ricontatto" required><span>Chiedo di essere ricontattato per la richiesta di attivazione del telepedaggio per la mia azienda. *</span></label>
        </div>
        <button type="submit" class="button" id="btnSubmit" disabled>Invia la richiesta</button>
        <p class="field-error" id="lead-error" role="alert" hidden></p>
      </form>
      <div id="conferma" class="confirmation" tabindex="-1" hidden>
        <strong>Richiesta ricevuta</strong>
        <p>Ti ricontatteremo per proseguire con la richiesta di attivazione.</p>
      </div>
    </section>
  </div>
</main>
<?php
$pageScripts = '<script src="lead-form.js" defer></script>';
include __DIR__ . '/footer.php';
?>
