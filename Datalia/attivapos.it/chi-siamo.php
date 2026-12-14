<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Chi siamo';
$pageDescription = 'Scopri il ruolo di AttivaPos nella raccolta delle richieste per POS e pagamenti digitali.';
include __DIR__ . '/header.php';
?>
<main>
  <header class="about-opening">
    <div class="wrap about-layout">
      <div class="about-intro">
        <p class="eyebrow">Chi siamo</p>
        <h1>AttivaPos</h1>
        <p>Raccogliamo le richieste di negozi, professionisti e imprese interessati alle soluzioni di pagamento di Worldline.</p>
        <a class="about-link" href="servizi.php">Scopri le soluzioni Worldline <span aria-hidden="true">→</span></a>
      </div>
      <figure class="about-photo about-photo-boutique">
        <img src="output/immagini/boutique-cerchio.webp" alt="Una commerciante sistema le borse sugli scaffali della sua boutique" width="1254" height="1254" fetchpriority="high">
      </figure>
    </div>
  </header>

  <section class="wrap payment-feature" aria-labelledby="destinatari">
    <img class="payment-feature-image about-terminal" src="worldline-hi-pos.webp" alt="Terminale Hi-POS bianco di Worldline" width="344" height="446" loading="lazy">
    <div>
      <h2 id="destinatari">Ogni attività incassa in modo diverso</h2>
      <p>In un ristorante il cliente può pagare al tavolo. Un professionista può aver bisogno di incassare durante un intervento a domicilio. Un negozio online, invece, riceve il pagamento al momento dell’ordine.</p>
      <p>Quando compili il modulo, parti da come lavori oggi e da dove vorresti poter ricevere i pagamenti. Sono le informazioni che aiutano a individuare quali opzioni Worldline approfondire.</p>
    </div>
  </section>
  <section class="wrap about-grid" aria-labelledby="dopo-la-richiesta">
    <div class="about-audience" data-reveal>
      <h2>Cosa raccontarci durante il ricontatto</h2>
      <ul class="about-preparation">
        <li>Dove vendi oggi e se incassi anche online o fuori sede.</li>
        <li>Quali strumenti usi già, ad esempio un POS, un sistema di cassa o una piattaforma e-commerce.</li>
        <li>Quali aspetti vuoi chiarire, come le commissioni, i tempi di accredito o la compatibilità con i tuoi dispositivi.</li>
      </ul>
    </div>

    <div class="about-aside" data-reveal>
      <h2 id="dopo-la-richiesta">Cosa succede dopo la richiesta</h2>
      <ol class="about-steps">
        <li><span><strong>Ti ricontattiamo.</strong> Il referente indicato nel modulo può spiegare dove vende e come riceve i pagamenti.</span></li>
        <li><span><strong>Verifichi le opzioni.</strong> Durante il ricontatto puoi chiedere quali servizi sono disponibili per l’azienda e quali documenti servono per procedere.</span></li>
      </ol>
      <a class="button" href="contatti.php">Chiedi informazioni <span aria-hidden="true">↗</span></a>
    </div>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
