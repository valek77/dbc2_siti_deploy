<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Chiedi informazioni';
$pageDescription = 'Contatta AttivaPos per informazioni su POS e pagamenti digitali.';
include __DIR__ . '/header.php';
?>
<main class="contact">
  <div class="wrap contact-grid">
    <div>
      <p class="eyebrow">POS e pagamenti digitali</p>
      <h1>Chiedi <em>informazioni.</em></h1>
      <p class="lede">Lascia i recapiti del referente della tua azienda. Ti ricontatteremo per capire come vuoi ricevere i pagamenti e illustrarti le opzioni Worldline per la tua attività.</p>
<?php if ($siteCompany['email_supporto'] !== '') { ?>
      <p>Per informazioni, scrivi a <a href="mailto:<?= $siteCompany['email_supporto'] ?>"><?= $siteCompany['email_supporto'] ?></a>.</p>
<?php } ?>
    </div>
    <section class="form-panel" aria-labelledby="referente">
      <h2 id="referente">Dati del referente</h2>
      <p class="form-note">I campi con * sono obbligatori.</p>
      <form id="leadForm" action="lead.php" method="post" novalidate>
<?php
        // Campi attivi della landing (DBC2 → campi_form); etichette del sito per i campi storici.
        $labelsSito = ['nome_cognome' => 'Nome e cognome', 'telefono' => 'Cellulare', 'email' => 'Email di lavoro'];
        include __DIR__ . '/_campi-form.php';
        ?>
<?php
        // Consensi mostrati solo se abilitati sulla landing (0=ricontatto, 1=privacy,
        // 2=marketing). Se i dati della landing non sono disponibili (API giù e nessuna
        // cache) mostro ricontatto e privacy, che restano obbligatori.
        $landingNota = $LANDING_PAGE['id'] !== '';
        $mostraRicontatto = !$landingNota || $LANDING_PAGE['mostra_consenso_0'] !== '';
        $mostraPrivacy = !$landingNota || $LANDING_PAGE['mostra_consenso_1'] !== '';
        $mostraMarketing = $landingNota && $LANDING_PAGE['mostra_consenso_2'] !== '';
        ?>
<?php if ($mostraPrivacy || $mostraRicontatto || $mostraMarketing) { ?>
        <div class="consents">
<?php if ($mostraPrivacy) { ?>
          <label><input type="checkbox" name="consenso_privacy" required><span>Dichiaro di aver letto l’<a href="privacy-policy.php">informativa privacy</a>. *</span></label>
<?php } ?>
<?php if ($mostraRicontatto) { ?>
          <label><input type="checkbox" name="consenso_ricontatto" required><span>Chiedo di essere ricontattato per ricevere informazioni sulle soluzioni di pagamento per la mia attività. *</span></label>
<?php } ?>
<?php if ($mostraMarketing) { ?>
          <label><input type="checkbox" name="consenso_marketing"><span>Acconsento a ricevere comunicazioni promozionali da <?= $siteCompany['company_name'] !== '' ? $siteCompany['company_name'] : 'noi' ?> tramite telefono, email, SMS e altri strumenti di comunicazione.</span></label>
<?php } ?>
        </div>
<?php } ?>
        <button type="submit" class="button" id="btnSubmit" disabled>Invia la richiesta</button>
        <p class="field-error" id="lead-error" role="alert" hidden></p>
      </form>
      <div id="conferma" class="confirmation" tabindex="-1" hidden>
        <strong>Richiesta ricevuta</strong>
        <p>Ti ricontatteremo per rispondere alla tua richiesta di informazioni.</p>
      </div>
    </section>
  </div>
</main>
<?php
$pageScripts = '<script src="lead-form.js" defer></script>';
include __DIR__ . '/footer.php';
?>
