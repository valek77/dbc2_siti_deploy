<?php
require __DIR__ . '/_config.php';
$guides = require __DIR__ . '/_guide-servizi.php';
$pageTitle = 'Servizi';
$pageDescription = 'Scopri Hi-POS, Hi-POS mini e pHey!, le soluzioni Worldline per incassare in negozio, in mobilità e online.';
include __DIR__ . '/header.php';
?>
<main>
  <section class="service-intro">
    <div class="wrap service-intro-copy">
      <h1>Soluzioni di pagamento <em>Worldline</em></h1>
      <p class="lede">Scegli come incassare al banco, quando lavori fuori sede o sul tuo e-commerce.</p>
      <a class="button" href="#soluzioni">Confronta le soluzioni <span aria-hidden="true">↓</span></a>
    </div>
  </section>
  <div class="wrap guide">
    <section class="guide-section" aria-labelledby="soluzioni">
      <h2 id="soluzioni">POS e incassi online</h2>
      <?php include __DIR__ . '/_schede-servizi.php'; ?>
    </section>
    <section class="payment-feature" aria-labelledby="pagamenti-in-presenza">
      <img class="payment-feature-image" src="output/immagini/pagamento-contactless.webp" alt="Una cliente avvicina la carta a un terminale contactless" width="1536" height="1024" loading="lazy">
      <div>
        <h2 id="pagamenti-in-presenza">Incassa dove incontri i clienti</h2>
        <p>Se il pagamento avviene al banco o al tavolo, Hi-POS abbina il lettore contactless alla stampante integrata. Se lavori fuori sede, Hi-POS mini è più compatto e puoi valutare anche Tap on Mobile, che permette di incassare contactless su uno smartphone o tablet compatibile.</p>
      </div>
    </section>
    <section class="guide-section" aria-labelledby="oltre-il-pos">
      <h2 id="oltre-il-pos">Pagamenti a distanza e gestione degli incassi</h2>
      <div class="card-grid guide-cards">
        <article class="card" id="clicpay">
          <h3>ClicPay per inviare un link</h3>
          <p>Se concordi ordini o prenotazioni con i clienti a distanza, puoi inviare una richiesta di pagamento via e-mail o SMS. ClicPay consente anche di generare un QR code da mostrare al cliente.</p>
        </article>
        <article class="card">
          <h3>Byond per consultare i movimenti</h3>
          <p>Il portale esercenti di Worldline consente di consultare le transazioni e i report dei punti vendita e dell’e-commerce associati al profilo.</p>
        </article>
      </div>
    </section>
    <section class="guide-checklist" aria-labelledby="verifiche">
      <h2 id="verifiche">Cosa verificare prima di scegliere</h2>
      <ul>
        <li>Quali costi fissi e commissioni per transazione prevede il contratto?</li>
        <li>Quali carte e wallet posso accettare e quando riceverò gli accrediti?</li>
        <li>Il servizio è compatibile con la mia cassa, il mio smartphone o il mio e-commerce?</li>
      </ul>
      <a class="button" href="contatti.php">Chiedi informazioni <span aria-hidden="true">↗</span></a>
    </section>
  </div>
</main>
<?php include __DIR__ . '/footer.php'; ?>
