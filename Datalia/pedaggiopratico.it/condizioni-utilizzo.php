<?php
require __DIR__ . '/_config.php';

$ragioneSociale = $siteCompany['company_name'];
$emailContatto = $siteCompany['email_supporto'] ?: $siteCompany['pec'];
$pageTitle = 'Condizioni di utilizzo';
$pageDescription = 'Condizioni di utilizzo del sito Pedaggio Pratico.';

include __DIR__ . '/header.php';
?>

  <main class="legal-content">
    <h1>Condizioni di utilizzo</h1>
    <h2>Premessa</h2>
    <p>Le presenti condizioni disciplinano l’uso del sito Pedaggio Pratico<?php if ($ragioneSociale !== '') { ?>, gestito da <strong><?= $ragioneSociale ?></strong><?php } ?>.</p>

    <h2>Oggetto del sito</h2>
    <p>Pedaggio Pratico raccoglie richieste di ricontatto da parte delle aziende interessate ad attivare il telepedaggio per i propri veicoli. L’invio del modulo avvia la richiesta di contatto. L’eventuale attivazione segue le condizioni del servizio e i passaggi successivi comunicati al referente.</p>

    <h2>Diritti e doveri dell’utente</h2>
    <p>L’utente si impegna a utilizzare il Sito in modo lecito, corretto e conforme alle presenti Condizioni Generali. In particolare, si impegna a non utilizzare il Sito per finalità illecite o fraudolente.</p>

    <h2>Limitazioni di responsabilità</h2>
    <p>La Società non potrà essere ritenuta responsabile per danni derivanti dall'uso o dal mancato uso del Sito, o dall'affidamento riposto sulle informazioni in esso contenute, salvo i casi di dolo o colpa grave.</p>

    <h2>Proprietà intellettuale</h2>
    <p>Tutti i contenuti presenti sul Sito sono di proprietà dei rispettivi titolari dei diritti e sono protetti dalla normativa sulla proprietà intellettuale.</p>

    <h2>Comunicazioni</h2>
<?php if ($emailContatto) { ?>    <p>Per qualsiasi richiesta di assistenza o segnalazione, è possibile scrivere a: <a href="mailto:<?= $emailContatto ?>" style="color:var(--primary); font-weight:600;"><?= $emailContatto ?></a>.</p>
<?php } ?>

  </main>

<?php include __DIR__ . '/footer.php'; ?>
