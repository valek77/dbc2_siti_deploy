<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Telepedaggio per aziende';
$pageDescription = 'Richiedi un contatto per avviare l’attivazione del telepedaggio per i veicoli della tua azienda.';
include __DIR__ . '/header.php';
?>
<main>
  <section class="home-showcase" aria-label="Telepedaggio per aziende" data-home-showcase>
    <img class="home-showcase-photo" src="home-viadotto.webp" alt="" fetchpriority="high">
    <div class="wrap home-showcase-inner">
      <div class="home-message">
        <p class="eyebrow">Telepedaggio aziendale</p>
        <h1 data-home-title>Telepedaggio per la tua azienda.</h1>
        <p class="lede" data-home-description>Gestisci i pedaggi dei tuoi veicoli e avvia la richiesta di attivazione con Pedaggio Pratico.</p>
      </div>
      <div class="hero-actions">
        <a class="button" href="contatti.php">Richiedi l’attivazione <span aria-hidden="true">↗</span></a>
        <a href="servizi.php">Esplora i servizi <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>
  <section id="servizi" class="wrap section" aria-labelledby="titolo-servizi">
    <h2 id="titolo-servizi">Servizi di mobilità per le aziende</h2>
    <div class="card-grid">
      <article class="card" data-reveal>
        <span class="card-symbol" aria-hidden="true">⇥</span>
        <h3><a href="servizio.php?voce=autostrada">Autostrada</a></h3>
        <p>Usa le corsie abilitate e paga il pedaggio automaticamente con il dispositivo di telepedaggio.</p>
      </article>
      <article class="card" data-reveal>
        <span class="card-symbol" aria-hidden="true">P</span>
        <h3><a href="servizio.php?voce=parcheggi">Parcheggi convenzionati</a></h3>
        <p>Con le soluzioni che includono il servizio, puoi pagare la sosta con il dispositivo nelle strutture aderenti.</p>
      </article>
      <article class="card" data-reveal>
        <span class="card-symbol" aria-hidden="true">€</span>
        <h3><a href="servizio.php?voce=spese">Gestione delle spese</a></h3>
        <p>Consulta i movimenti e tieni traccia delle spese di mobilità dei veicoli aziendali.</p>
      </article>
    </div>
  </section>
  <section class="home-journeys" aria-labelledby="titolo-trasferte">
    <div class="wrap section">
      <h2 id="titolo-trasferte">Viaggi di lavoro in Europa</h2>
      <div class="home-journey-grid">
        <article class="home-journey" data-reveal>
          <img src="immagini-servizi/europa.webp" alt="Un furgone viaggia su un’autostrada alpina" width="1440" height="960" loading="lazy">
          <div>
            <span class="card-symbol" aria-hidden="true">↗</span>
            <h3>Trasferte oltre confine</h3>
            <p>Se viaggi con un mezzo leggero, verifica prima di partire che il dispositivo europeo copra i Paesi e le tratte del tuo itinerario.</p>
            <a href="servizio.php?voce=europa">Prepara il viaggio in Europa <span aria-hidden="true">→</span></a>
          </div>
        </article>
      </div>
    </div>
  </section>
  <section class="wrap section home-fleet" aria-labelledby="titolo-flotta">
    <img src="gestione-flotta.webp" alt="Due colleghi verificano i dati di un furgone aziendale su un tablet" width="1160" height="774" loading="lazy" data-reveal>
    <div data-reveal>
      <h2 id="titolo-flotta">Quando cambia un mezzo, cosa controllare?</h2>
      <p>Se sostituisci un furgone o assegni un’auto a un collega, verifica che i servizi seguano il veicolo giusto.</p>
      <ul class="home-checks">
        <li>Aggiorna la targa associata al dispositivo.</li>
        <li>Controlla quali servizi vanno abilitati sul nuovo mezzo.</li>
        <li>Verifica i primi movimenti per attribuire le spese correttamente.</li>
      </ul>
      <a href="servizio.php?voce=dispositivi">Guida a dispositivi e targhe <span aria-hidden="true">→</span></a>
    </div>
  </section>
  <section class="wrap section steps" data-reveal aria-labelledby="come-funziona">
    <h2 id="come-funziona">Come richiedere l’attivazione</h2>
    <ol>
      <li><strong>Lascia i tuoi recapiti</strong><span>Compila il modulo con i dati del referente aziendale.</span></li>
      <li><strong>Parlaci dei tuoi veicoli</strong><span>Durante il ricontatto, indica quanti mezzi usi e come li impieghi.</span></li>
      <li><strong>Valuta come procedere</strong><span>Chiedi quali condizioni si applicano e quali documenti servono per l’attivazione.</span></li>
    </ol>
    <a class="button" href="contatti.php">Vai al modulo <span aria-hidden="true">↗</span></a>
  </section>
</main>
<?php
$pageScripts = '<script src="home-slides.js" defer></script>';
include __DIR__ . '/footer.php';
?>
