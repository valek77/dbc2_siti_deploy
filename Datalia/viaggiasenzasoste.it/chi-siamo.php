<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Chi siamo';
$pageDescription = 'Scopri il progetto informativo Viaggio Senza Soste.';
include __DIR__ . '/header.php';
?>
<main>
  <header class="about-opening">
    <div class="wrap about-layout">
      <div class="about-intro">
        <p class="eyebrow">Chi siamo</p>
        <h1>Viaggio Senza Soste</h1>
        <p>Viaggio Senza Soste raccoglie guide pratiche per chi si sposta su strada in auto o furgone.</p>
      </div>
      <figure class="about-photo">
        <img src="foto-mobilita/azienda.webp" alt="Colleghi riuniti in un ufficio operativo" width="1536" height="1024" fetchpriority="high">
      </figure>
    </div>
  </header>

  <section class="wrap about-grid" aria-labelledby="destinatari">
    <div class="about-aside" data-reveal>
      <h2>Come usare le guide</h2>
      <ol class="about-steps">
        <li><span><strong>Prima di partire.</strong> Consulta le informazioni su percorso, pedaggi e soste.</span></li>
        <li><span><strong>Per gli aggiornamenti.</strong> Verifica avvisi, tariffe e condizioni sui canali dei gestori di strade e parcheggi.</span></li>
      </ol>
      <a class="button" href="contatti.php">Contatti <span aria-hidden="true">↗</span></a>
    </div>

    <div class="about-audience" data-reveal>
      <h2 id="destinatari">Per chi viaggia su strada</h2>
      <p>Le guide si rivolgono a chi organizza spostamenti personali o trasferte di lavoro.</p>
      <a class="about-link" href="servizi.php">Esplora le guide <span aria-hidden="true">→</span></a>
    </div>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
