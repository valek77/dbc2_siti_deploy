<?php
require __DIR__ . '/_config.php';
$pageDescription = 'Scopri le offerte Loomen luce e gas per casa e impresa. Ti aiutiamo a leggere la bolletta e a capire costi e condizioni.';
$headerOverHero = true;
include __DIR__ . '/header.php';
?>

<main class="home-page">

  <!-- HERO -->
  <section class="loomen-hero">
    <h1 class="visually-hidden">Loomen. Ogni giorno, al tuo fianco.</h1>
    <p class="visually-hidden">Energia semplice, umana, vicina. Scegliere soluzioni luce e gas è più semplice. Ti spieghiamo le offerte in parole semplici e se hai un dubbio, puoi parlarne con noi.</p>
    <img src="loomen-hero.webp" alt="" width="1920" height="1080" fetchpriority="high">
    <div class="loomen-hero-actions">
      <a href="tariffe.php" class="btn-primary">Scopri le offerte <span aria-hidden="true">→</span></a>
      <a href="contatti.php#form" class="btn-outline">Ti chiamiamo noi</a>
    </div>
  </section>

  <section class="loomen-highlights" aria-label="Consulenza e offerte Loomen">
    <article class="loomen-highlight loomen-highlight--coral">
      <h2>Una persona con cui parlare</h2>
      <p>Hai una bolletta in mano e non sai da dove partire? Un consulente ti aiuta a leggere i consumi e a capire le voci di spesa.</p>
    </article>
    <div class="loomen-highlight-photo">
      <img src="home-consulenza.png" alt="Un incontro di consulenza" width="1200" height="900" loading="lazy">
    </div>
    <article class="loomen-highlight loomen-highlight--violet">
      <h2>Quanto costa la tua energia?</h2>
      <p>Guarda quanto paghi per ogni unità consumata e qual è il corrispettivo annuo. Entrambi sono indicati nelle schede delle offerte.</p>
    </article>
    <div class="loomen-highlight-photo loomen-highlight-wide">
      <img src="home-sostenibilita.png" alt="" width="1200" height="675" loading="lazy">
    </div>
    <article class="loomen-highlight loomen-highlight--blue loomen-highlight-wide">
      <h2>Energia da fonti rinnovabili</h2>
      <p>Le offerte Loomen Casa Fissa Luce e Loomen Energia Business Luce prevedono energia elettrica 100% green.</p>
      <a href="tariffe.php#offerte">Consulta le schede <span aria-hidden="true">→</span></a>
    </article>
  </section>

  <section class="section loomen-intro">
    <div class="container">
      <div class="section-head">
        <h2 class="section-title">Luce e gas, spiegati bene</h2>
        <p class="section-sub">Partiamo dai tuoi consumi. Ti aiutiamo a leggere la bolletta e a capire quanto paghi e come si forma il prezzo.</p>
      </div>
      <div class="loomen-audiences">
        <article class="loomen-audience">
          <h3>Per la tua casa</h3>
          <p>Scopri le offerte luce e gas a prezzo fisso e controlla quanto costa ogni unità di energia che consumi.</p>
          <a class="btn-primary" href="tariffe.php?profilo=casa#offerte">Offerte per la casa</a>
        </article>
        <article class="loomen-audience">
          <h3>Per la tua attività</h3>
          <p>Scopri le offerte luce e gas indicizzate e come il prezzo segue il mercato.</p>
          <a class="btn-primary" href="tariffe.php?profilo=business#offerte">Offerte per le imprese</a>
        </article>
      </div>
    </div>
  </section>

  <section class="section loomen-guidance">
    <div class="container loomen-guidance-inner">
      <div class="section-head">
        <h2 class="section-title">Partiamo dalla tua bolletta</h2>
        <p class="section-sub">Tienila a portata di mano. Ci aiuterà a capire le tue abitudini di consumo.</p>
      </div>
      <ol class="loomen-steps">
        <li><h3>Lasciaci i tuoi recapiti</h3><p>Puoi anche indicare l’offerta che vuoi approfondire.</p></li>
        <li><h3>Parla con un consulente</h3><p>Ti richiamiamo e rispondiamo alle tue domande su costi e condizioni.</p></li>
        <li><h3>Valuta con calma</h3><p>Confronta le condizioni con la tua fornitura prima di decidere.</p></li>
      </ol>
      <a class="btn-primary" href="contatti.php#form">Parla con un consulente</a>
    </div>
  </section>

  <section class="section loomen-faq" id="domande-frequenti" aria-labelledby="loomen-faq-title">
    <div class="container">
      <div>
        <h2 class="section-title" id="loomen-faq-title">Hai ancora qualche dubbio?</h2>
        <a class="btn-primary" href="contatti.php#form">Ti richiamiamo noi</a>
      </div>
      <div class="loomen-questions">
        <details>
          <summary>Che differenza c’è tra prezzo fisso e indicizzato?</summary>
          <p>Con il prezzo fisso il corrispettivo al consumo è stabilito dal contratto. Con il prezzo indicizzato segue un indice di mercato, a cui si aggiunge il contributo indicato nella scheda dell’offerta.</p>
        </details>
        <details>
          <summary>Dove trovo POD e PDR?</summary>
          <p>Li trovi nella sezione dedicata ai dati della fornitura della bolletta: il POD identifica la fornitura elettrica, il PDR quella del gas.</p>
        </details>
        <details>
          <summary>Quando riceverò il ricontatto?</summary>
          <p>Puoi chiedere di essere ricontattato da Loomen Energia entro 7 giorni compilando il modulo.</p>
        </details>
      </div>
    </div>
  </section>

</main>

<?php include __DIR__ . '/footer.php'; ?>
