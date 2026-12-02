<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Guida alla viabilità';
$pageDescription = 'Guide alla viabilità per organizzare viaggi in auto o furgone, in Italia e in Europa.';
include __DIR__ . '/header.php';
?>
<main>
  <section class="wrap home-intro" aria-labelledby="titolo-home">
    <div class="home-intro-copy">
      <h1 id="titolo-home">Viaggiare informati, <em>in Italia e in Europa.</em></h1>
      <p>Consulta le guide su autostrade, pedaggi e parcheggi per organizzare i tuoi spostamenti.</p>
      <div class="hero-actions">
        <a class="button" href="servizi.php">Esplora le guide <span aria-hidden="true">↗</span></a>
      </div>
    </div>
    <img class="home-intro-photo" src="foto-mobilita/costa.webp" alt="Un furgone percorre una strada lungo la costa italiana" width="1536" height="1024" fetchpriority="high">
  </section>

  <section class="home-services" aria-labelledby="titolo-servizi">
    <div class="wrap home-services-inner">
      <h2 id="titolo-servizi">Informazioni per mettersi in viaggio</h2>
      <div class="home-service-links">
        <a href="servizio.php?voce=autostrada"><strong>Autostrada</strong><span>Pedaggio automatico nelle corsie abilitate.</span><span aria-hidden="true">↗</span></a>
        <a href="servizio.php?voce=parcheggi"><strong>Parcheggi</strong><span>Accessi, orari e modalità di pagamento.</span><span aria-hidden="true">↗</span></a>
        <a href="servizio.php?voce=spese"><strong>Gestione delle spese</strong><span>Consulta i movimenti dei veicoli aziendali.</span><span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>
  <section class="home-journeys" aria-labelledby="titolo-trasferte">
    <div class="wrap section">
      <h2 id="titolo-trasferte">Organizzare il viaggio</h2>
      <div class="home-journey-grid">
        <article class="home-journey" data-reveal>
          <img src="foto-mobilita/parcheggi.webp" alt="Un furgone all’ingresso di un parcheggio coperto" width="1536" height="1024" loading="lazy">
          <div>
            <h3>Dove lasciare il veicolo</h3>
            <p>Prima di arrivare, verifica gli orari, le tariffe e le dimensioni ammesse dalla struttura.</p>
            <a href="servizio.php?voce=parcheggi">Consulta la guida ai parcheggi <span aria-hidden="true">→</span></a>
          </div>
        </article>
        <article class="home-journey" data-reveal>
          <img src="foto-mobilita/europa.webp" alt="Un furgone percorre un’autostrada in una valle alpina" width="1536" height="1024" loading="lazy">
          <div>
            <h3>Viaggi di lavoro all’estero</h3>
            <p>Controlla come si pagano i pedaggi nei Paesi che attraversi e quali regole si applicano al tuo veicolo.</p>
            <a href="servizio.php?voce=europa">Prepara il viaggio in Europa <span aria-hidden="true">→</span></a>
          </div>
        </article>
      </div>
    </div>
  </section>
  <section class="wrap section home-fleet" aria-labelledby="titolo-flotta">
    <img src="foto-mobilita/flotta.webp" alt="Due colleghi consultano un tablet accanto a un furgone aziendale" width="1536" height="1024" loading="lazy" data-reveal>
    <div data-reveal>
      <h2 id="titolo-flotta">Cosa verificare quando cambi veicolo</h2>
      <p>Quando sostituisci un furgone o riassegni un’auto, controlla che i servizi siano associati al mezzo corretto.</p>
      <ul class="home-checks">
        <li>Aggiorna la targa associata al dispositivo.</li>
        <li>Controlla quali servizi vanno abilitati sul nuovo mezzo.</li>
        <li>Verifica i primi movimenti per attribuire le spese correttamente.</li>
      </ul>
      <a href="servizio.php?voce=dispositivi">Guida a dispositivi e targhe <span aria-hidden="true">→</span></a>
    </div>
  </section>
  <section class="home-checklist" aria-labelledby="titolo-controlli">
    <div class="wrap section steps">
      <h2 id="titolo-controlli">Controlli prima di partire</h2>
      <ol>
        <li><strong>Controlla il percorso</strong><span>Consulta gli avvisi dei gestori stradali su lavori, chiusure e deviazioni.</span></li>
        <li><strong>Verifica i pedaggi</strong><span>Controlla tariffe e modalità di pagamento sulle tratte previste.</span></li>
        <li><strong>Pianifica le soste</strong><span>Verifica gli accessi e gli orari dei parcheggi lungo il tragitto.</span></li>
      </ol>
      <a class="button" href="servizi.php">Tutte le guide <span aria-hidden="true">↗</span></a>
    </div>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
