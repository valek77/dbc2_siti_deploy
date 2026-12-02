<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Guide alla viabilità';
$pageDescription = 'Guide pratiche su autostrade, pedaggi, parcheggi e viaggi in Europa.';
include __DIR__ . '/header.php';
?>
<main>
  <section class="service-intro">
    <div class="wrap service-intro-grid">
      <div>
        <h1>Guide alla <em>viabilità</em></h1>
        <p class="lede">Consulta le informazioni su pedaggi, parcheggi e trasferte. Prima di partire, controlla la segnaletica e gli avvisi dei gestori del percorso.</p>
        <a class="button service-download" href="output/pdf/guida-alla-viabilita.pdf" download>Scarica la guida informativa (PDF) <span aria-hidden="true">↓</span></a>
      </div>
      <img class="service-photo" src="foto-mobilita/casello.webp" alt="Un furgone si avvicina a un casello autostradale" fetchpriority="high">
    </div>
  </section>
  <div class="wrap guide">
    <nav class="guide-index" aria-label="Indice dei servizi">
      <a href="#pedaggi">Pedaggi e soste</a>
      <a href="#estero">Viaggi all’estero</a>
      <a href="#flotta">Gestione della flotta</a>
      <a href="#partenza">Prima di partire</a>
    </nav>

    <section class="guide-section" id="pedaggi">
      <h2>Pedaggi e soste</h2>
      <div class="card-grid guide-cards">
        <article class="card" data-reveal id="autostrada">
          <span class="card-symbol guide-symbol" aria-hidden="true">🛣︎</span>
          <h3>Autostrada in Italia</h3>
          <p>Al casello, scegli la corsia in base alla segnaletica e alla modalità di pagamento che intendi usare.</p>
          <a href="servizio.php?voce=autostrada">Come pagare il pedaggio <span aria-hidden="true">→</span></a>
        </article>
        <article class="card" data-reveal id="parcheggi">
          <span class="card-symbol guide-symbol" aria-hidden="true">P</span>
          <h3>Parcheggi</h3>
          <p>Prima di arrivare in aeroporto, in stazione o in fiera, controlla orari, tariffe e modalità di accesso del parcheggio.</p>
          <a href="servizio.php?voce=parcheggi">Come pagare la sosta <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </section>

    <section class="guide-section" id="estero">
      <h2>Viaggi all’estero</h2>
      <div class="card-grid guide-cards">
        <article class="card" data-reveal>
          <span class="card-symbol guide-symbol" aria-hidden="true">✦</span>
          <h3>Autostrada in Europa</h3>
          <p>Verifica le regole dei Paesi che attraverserai, anche per pedaggi, eventuali vignette e categorie di veicoli.</p>
          <a href="servizio.php?voce=europa">Cosa controllare prima di partire <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </section>

    <section class="guide-section" id="flotta">
      <h2>Gestione della flotta</h2>
      <div class="card-grid guide-cards">
        <article class="card" data-reveal id="spese">
          <span class="card-symbol guide-symbol" aria-hidden="true">€</span>
          <h3>Movimenti e fatture</h3>
          <p>Consulta i movimenti e scarica le fatture dall’area riservata o dal portale previsto dalla tua soluzione. Per riconciliare le spese, confronta i transiti con i veicoli in uso nelle date delle trasferte.</p>
          <a href="servizio.php?voce=spese">Come consultare le spese <span aria-hidden="true">→</span></a>
        </article>
        <article class="card" data-reveal>
          <span class="card-symbol guide-symbol" aria-hidden="true">▤</span>
          <h3>Dispositivi e targhe</h3>
          <p>Tieni un elenco dei dispositivi assegnati ai veicoli. Quando cambia un mezzo, controlla nel portale le targhe associate e verifica quali servizi vanno abilitati sulla nuova targa.</p>
          <a href="servizio.php?voce=dispositivi">Come gestire le targhe <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </section>

    <section class="guide-checklist" data-reveal id="partenza">
      <h2>Prima di partire</h2>
      <ul>
        <li>Controlla gli avvisi dei gestori su traffico, lavori e deviazioni.</li>
        <li>Verifica in anticipo le modalità di pagamento, gli orari dei parcheggi e le regole di accesso previste sul tragitto.</li>
        <li>Per un viaggio all’estero, verifica le modalità di pagamento dei pedaggi e le dotazioni richieste lungo l’itinerario.</li>
      </ul>
      <a class="button" href="contatti.php">Contatti <span aria-hidden="true">↗</span></a>
    </section>
  </div>
</main>
<?php include __DIR__ . '/footer.php'; ?>
