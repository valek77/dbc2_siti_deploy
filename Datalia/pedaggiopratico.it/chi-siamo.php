<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Chi siamo';
$pageDescription = 'Scopri il ruolo di Pedaggio Pratico nelle richieste di attivazione del telepedaggio per le aziende.';
include __DIR__ . '/header.php';
?>
<main>
  <header class="about-opening">
    <div class="wrap about-layout">
      <div class="about-intro">
        <p class="eyebrow">Chi siamo</p>
        <h1>Pedaggio Pratico</h1>
        <p>Raccogliamo le richieste delle aziende che vogliono attivare il telepedaggio per le proprie auto, i furgoni o una flotta.</p>
      </div>
      <figure class="about-photo">
        <img src="chi-siamo-mobilita.webp" alt="Due colleghi si confrontano in ufficio sull’organizzazione delle trasferte" width="1260" height="840" fetchpriority="high">
      </figure>
    </div>
  </header>

  <section class="wrap about-grid" aria-labelledby="destinatari">
    <div class="about-aside" data-reveal>
      <h2>Cosa succede dopo la richiesta</h2>
      <ol class="about-steps">
        <li><span><strong>Ti ricontattiamo.</strong> Il referente indicato nel modulo può descrivere i mezzi in uso e i tragitti abituali.</span></li>
        <li><span><strong>Verifichi le opzioni.</strong> Durante il ricontatto puoi chiedere quali servizi sono disponibili per l’azienda e quali documenti servono per procedere.</span></li>
      </ol>
      <a class="button" href="contatti.php">Richiedi l’attivazione <span aria-hidden="true">↗</span></a>
    </div>

    <div class="about-audience" data-reveal>
      <h2 id="destinatari">Per chi organizza i viaggi di lavoro</h2>
      <p>Il modulo è pensato per chi gestisce i veicoli aziendali, coordina le trasferte o tiene sotto controllo le spese della flotta.</p>
      <a class="about-link" href="servizi.php">Esplora i servizi <span aria-hidden="true">→</span></a>
    </div>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
