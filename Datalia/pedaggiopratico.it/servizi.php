<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Servizi';
$pageDescription = 'Guida pratica ai servizi di telepedaggio per autostrada, parcheggi e gestione dei veicoli aziendali.';
include __DIR__ . '/header.php';
?>
<main>
  <section class="service-intro">
    <div class="wrap service-intro-grid">
      <div>
        <h1>Servizi di telepedaggio <em>per aziende.</em></h1>
        <p class="lede">Dai pedaggi alle soste, scopri come funzionano i servizi di telepedaggio e cosa verificare prima di metterti in viaggio. La disponibilità dipende dalla soluzione e dai servizi abilitati sul contratto.</p>
        <a class="button service-download" href="output/pdf/guida-telepedaggio-aziende.pdf" download>Scarica la guida informativa (PDF) <span aria-hidden="true">↓</span></a>
      </div>
      <img class="service-photo" src="casello-autostradale.webp" alt="Furgone in avvicinamento a un casello autostradale illuminato" fetchpriority="high">
    </div>
  </section>
  <div class="wrap guide">
    <nav class="guide-index" aria-label="Indice dei servizi">
      <a href="#pedaggi">Pedaggi e soste</a>
      <a href="#accessi">Viaggi all’estero</a>
      <a href="#flotta">Gestione della flotta</a>
      <a href="#partenza">Prima di partire</a>
    </nav>

    <section class="guide-section" id="pedaggi">
      <h2>Pedaggi e soste</h2>
      <div class="card-grid guide-cards">
        <article class="card" data-reveal id="autostrada">
          <span class="card-symbol guide-symbol" aria-hidden="true">🛣︎</span>
          <h3>Autostrada in Italia</h3>
          <p>Con il dispositivo attivo puoi pagare automaticamente il pedaggio nelle corsie abilitate. Segui la segnaletica del casello e verifica che la targa del veicolo sia associata al dispositivo.</p>
          <a href="servizio.php?voce=autostrada">Come usare il telepedaggio <span aria-hidden="true">→</span></a>
        </article>
        <article class="card" data-reveal id="parcheggi">
          <span class="card-symbol guide-symbol" aria-hidden="true">P</span>
          <h3>Parcheggi convenzionati</h3>
          <p>Prima di arrivare in aeroporto, in stazione o in fiera, controlla se la struttura aderisce. All’ingresso e all’uscita usa la corsia contrassegnata e attendi l’apertura della sbarra.</p>
          <a href="servizio.php?voce=parcheggi">Come pagare la sosta <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </section>

    <section class="guide-section" id="accessi">
      <h2>Viaggi all’estero</h2>
      <div class="card-grid guide-cards">
        <article class="card" data-reveal>
          <span class="card-symbol guide-symbol" aria-hidden="true">✦</span>
          <h3>Autostrada in Europa</h3>
          <p>Per le trasferte all’estero con mezzi leggeri, verifica che il dispositivo europeo sia previsto dalla tua soluzione e controlla la copertura per i Paesi e le tratte che percorrerai.</p>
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
        <li>Controlla che il dispositivo sia installato secondo le istruzioni e associato alla targa corretta.</li>
        <li>Verifica in anticipo corsie abilitate, parcheggi aderenti e regole di accesso delle zone a traffico limitato previste sul tragitto.</li>
        <li>Per una trasferta all’estero, verifica la copertura del dispositivo e i servizi attivi per ciascun Paese.</li>
      </ul>
      <a class="button" href="contatti.php">Richiedi l’attivazione <span aria-hidden="true">↗</span></a>
    </section>
  </div>
</main>
<?php include __DIR__ . '/footer.php'; ?>
