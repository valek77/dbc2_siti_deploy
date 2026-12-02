<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Contatti';
$pageDescription = 'Richiedi un ricontatto per informazioni sulle guide di Viaggio Senza Soste.';
include __DIR__ . '/header.php';
?>
<main class="contact">
  <div class="wrap contact-grid">
    <div>
      <h1>Contatti</h1>
      <p class="lede">Lascia i tuoi recapiti se desideri essere ricontattato per informazioni sulle guide.</p>
<?php if ($siteCompany['email_supporto'] !== '') { ?>
      <p>Per informazioni, scrivi a <a href="mailto:<?= $siteCompany['email_supporto'] ?>"><?= $siteCompany['email_supporto'] ?></a>.</p>
<?php } ?>
    </div>
    <section class="form-panel" aria-labelledby="referente">
      <h2 id="referente">I tuoi recapiti</h2>
      <p class="form-note">Compila tutti i campi contrassegnati con *.</p>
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
          <label for="fEmail">Email</label>
          <input id="fEmail" name="email" type="email" autocomplete="email" aria-describedby="errore-email">
          <div class="field-error" id="errore-email" data-error-for="fEmail"></div>
        </div>
        <div class="consents">
          <label><input type="checkbox" name="consenso_privacy" required><span>Dichiaro di aver letto l’<a href="privacy-policy.php">informativa privacy</a>. *</span></label>
          <label><input type="checkbox" name="consenso_ricontatto" required><span>Chiedo di essere ricontattato per informazioni sulle guide. *</span></label>
        </div>
        <button type="submit" class="button" id="btnSubmit" disabled>Invia la richiesta</button>
        <p class="field-error" id="lead-error" role="alert" hidden></p>
      </form>
      <div id="conferma" class="confirmation" tabindex="-1" hidden>
        <strong>Richiesta ricevuta</strong>
        <p>Ti ricontatteremo ai recapiti che hai indicato.</p>
      </div>
    </section>
  </div>
</main>
<?php
$pageScripts = '<script src="lead-form.js" defer></script>';
include __DIR__ . '/footer.php';
?>
