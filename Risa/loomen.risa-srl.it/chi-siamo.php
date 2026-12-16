<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Chi siamo';
$pageDescription = 'Scopri chi è ' . $brandName . ', come ti aiuta a leggere la bolletta e a confrontare le offerte luce e gas per casa e impresa.';
$headerOverHero = true;
include __DIR__ . '/header.php';
?>

<main class="about-page">
  <section class="page-hero">
    <img class="about-hero-photo" src="chi-siamo-hero.png" alt="" width="1200" height="675" fetchpriority="high">
    <div class="photo-overlay"></div>
    <div class="inner">
      <h1>Persone con cui parlare di energia</h1>
      <p>Dal primo dubbio sulla bolletta alla scelta di un’offerta, puoi parlare con chi ti spiega costi e condizioni in parole semplici.</p>
      <a class="btn-primary about-hero-cta" href="contatti.php#form">Parla con un consulente <span aria-hidden="true">→</span></a>
    </div>
  </section>

  <section class="section about-story" aria-labelledby="about-story-title">
    <div class="container about-pair">
      <div class="about-copy">
        <h2 class="section-title" id="about-story-title">Chi è Loomen Energia</h2>
        <p><?= $brandName ?> è un venditore di energia elettrica e gas per famiglie, professionisti e imprese.</p>
        <p>Quando ci contatti, partiamo da come usi l’energia. Una famiglia che concentra i consumi la sera ha esigenze diverse da un negozio aperto tutto il giorno. La bolletta aiuta a capire quanto consumi e quali voci incidono sulla spesa.</p>
        <p>Da lì puoi confrontare le offerte guardando il prezzo al consumo, la quota annua e le condizioni applicate.</p>
      </div>
      <img class="about-photo" src="chi-siamo-team.png" alt="Una famiglia esamina la documentazione con un consulente" width="1200" height="900" loading="lazy">
    </div>
  </section>

  <section class="section about-service" aria-labelledby="about-service-title">
    <div class="container">
      <div class="section-head">
        <h2 class="section-title" id="about-service-title">Cosa puoi chiederci</h2>
      </div>
      <div class="about-topics">
        <article class="loomen-highlight loomen-highlight--coral">
          <h3>Come si legge la bolletta?</h3>
          <p>Ti aiutiamo a trovare consumi, corrispettivo e quota fissa. Se vuoi confrontare due offerte, puoi partire da queste voci.</p>
        </article>
        <article class="loomen-highlight loomen-highlight--violet">
          <h3>Quando cambia il prezzo?</h3>
          <p>Ti spieghiamo la differenza tra un corrispettivo stabilito dal contratto e uno che segue un indice di mercato.</p>
        </article>
        <article class="loomen-highlight loomen-highlight--blue">
          <h3>Cosa controllo prima di scegliere?</h3>
          <p>Puoi chiederci chiarimenti sulla durata delle condizioni economiche, sulla quota annua o sulla documentazione dell’offerta.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section about-energy" aria-labelledby="about-energy-title">
    <div class="container about-pair">
      <img class="about-photo" src="chi-siamo-energy.png" alt="Pannelli solari e impianti eolici in un paesaggio collinare" width="1200" height="675" loading="lazy">
      <div class="about-copy">
        <h2 class="section-title" id="about-energy-title">Energia elettrica da fonti rinnovabili</h2>
        <p>Le offerte Loomen Casa Fissa Luce e Loomen Energia Business Luce prevedono energia elettrica 100% green. Nelle schede trovi anche il prezzo al consumo o l’indice di riferimento e la quota annua.</p>
        <a class="btn-primary" href="tariffe.php#offerte">Consulta le offerte <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>

  <section class="section about-contact" aria-labelledby="about-contact-title">
    <div class="container about-pair">
      <div class="about-copy">
        <h2 class="section-title" id="about-contact-title">Parliamo della tua fornitura</h2>
        <p>Se stai valutando un’offerta, tieni a portata di mano una bolletta recente. Puoi lasciarci i recapiti e indicare l’offerta su cui vuoi saperne di più.</p>
        <a class="btn-primary" href="contatti.php#form">Chiedi un ricontatto <span aria-hidden="true">→</span></a>
      </div>
      <img class="about-photo" src="home-consulenza.png" alt="" width="1200" height="900" loading="lazy">
    </div>
  </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
