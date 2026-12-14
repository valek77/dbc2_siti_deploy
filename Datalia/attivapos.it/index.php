<?php
require __DIR__ . '/_config.php';
$guides = require __DIR__ . '/_guide-servizi.php';
$pageTitle = 'POS e pagamenti digitali';
$pageDescription = 'Scopri le opzioni per accettare pagamenti in negozio, in mobilità e online. Richiedi un contatto con AttivaPos.';
include __DIR__ . '/header.php';
?>
<main>
  <section class="home-showcase" aria-labelledby="titolo-home">
    <img class="home-showcase-photo" src="pagamento-pos.webp" alt="" fetchpriority="high">
    <div class="wrap home-showcase-inner">
      <div class="home-message">
        <h1 id="titolo-home">Pagamenti digitali per la tua attività.</h1>
        <p class="lede">Scopri le soluzioni Worldline per incassare in negozio, in mobilità e sul tuo sito e-commerce.</p>
      </div>
      <div class="hero-actions">
        <a class="button" href="contatti.php">Chiedi informazioni <span aria-hidden="true">↗</span></a>
        <a href="servizi.php">Esplora le soluzioni <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>
  <section class="wrap section" aria-labelledby="titolo-servizi">
    <h2 id="titolo-servizi">Come vuoi incassare?</h2>
    <?php include __DIR__ . '/_schede-servizi.php'; ?>
  </section>
  <section class="sectors" aria-labelledby="titolo-settori">
    <div class="wrap section">
      <h2 id="titolo-settori">Qual è il tuo settore?</h2>
      <div class="sector-grid">
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <path d="M25 29v-7a5 5 0 0 1 5-5h12a5 5 0 0 1 5 5v7" />
            <rect x="11" y="28" width="50" height="35" rx="7" />
            <path d="M11 41a22 22 0 0 0 13 4h12" />
            <circle class="sector-icon-fill" cx="59" cy="59" r="15" />
            <path d="M59 52v14m-7-7h14" />
          </svg>
          <h3>Studi medici e professionisti</h3>
          <p>Accetta pagamenti in studio o durante gli appuntamenti fuori sede.</p>
          <a class="button" href="servizio.php?voce=pos-mobile">Vedi il POS compatto</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <circle cx="40" cy="42" r="25" />
            <path d="M5 24v14a4 4 0 0 0 8 0V24M9 24v38m64-38v38m0-38c-4 5-6 10-6 16h6" />
            <path class="sector-icon-fill" d="M28 37h21v8a10.5 10.5 0 0 1-21 0zm21 2h3a4 4 0 0 1 0 8h-3" />
            <path d="M25 56h30M35 32c3-3-3-5 0-8m8 8c3-3-3-5 0-8" />
          </svg>
          <h3>Bar e ristoranti</h3>
          <p>Incassa al banco o al tavolo e consegna al cliente la ricevuta.</p>
          <a class="button" href="servizio.php?voce=pos-negozio">Vedi il POS per il locale</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <path d="M11 35h43v30H11zm-4 0 7-14h36l7 14" />
            <path class="sector-icon-fill" d="M7 35h50v4a5 5 0 0 1-10 0 5 5 0 0 1-10 0 5 5 0 0 1-10 0 5 5 0 0 1-10 0 5 5 0 0 1-10 0z" />
            <path d="M17 65V50h12v15" />
            <path class="sector-icon-fill" d="m47 47 7-5 6 6 6-6 7 5 5 9-7 4-3-4v14H52V56l-3 4-7-4z" />
          </svg>
          <h3>Abbigliamento e negozi</h3>
          <p>Accetta pagamenti con carta o contactless alla cassa del tuo punto vendita.</p>
          <a class="button" href="servizio.php?voce=pos-negozio">Vedi il POS per il negozio</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <rect class="sector-icon-fill" x="11" y="20" width="48" height="19" rx="8" />
            <path d="M58 25h5a6 6 0 0 1 6 6v10a6 6 0 0 1-6 6H49a5 5 0 0 0-5 5v4" />
            <rect class="sector-icon-fill" x="39" y="55" width="10" height="19" rx="3" />
            <path d="M21 39v9a3 3 0 1 0 6 0v-3a3 3 0 1 1 6 0v11" />
            <path d="M21 25a5 5 0 0 0-5 5v1a4 4 0 0 0 4 4" />
          </svg>
          <h3>Artigianato e manifattura</h3>
          <p>Porta il POS con te quando lavori dal cliente o vendi in fiera.</p>
          <a class="button" href="servizio.php?voce=pos-mobile">Vedi il POS portatile</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <path class="sector-icon-fill" d="M29 20l3-9h16l3 9z" />
            <path d="M19 38l4-13a7 7 0 0 1 7-5h20a7 7 0 0 1 7 5l4 13M19 59v9h8v-9m26 0v9h8v-9" />
            <rect class="sector-icon-fill" x="13" y="38" width="54" height="22" rx="8" />
            <circle cx="23" cy="48" r="3" /><circle cx="57" cy="48" r="3" />
            <path d="M32 52h16" />
          </svg>
          <h3>Taxi e trasporti</h3>
          <p>Accetta pagamenti con carta a fine corsa con un terminale da portare a bordo.</p>
          <a class="button" href="servizio.php?voce=pos-mobile">Vedi il POS per i trasporti</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <ellipse class="sector-icon-fill" cx="30" cy="59" rx="19" ry="7" />
            <ellipse cx="30" cy="48" rx="15" ry="6" />
            <path d="M34 41V24h15v14m-8-14v-5m0 0c-7-2 0-10 0-10s7 8 0 10z" />
            <path class="sector-icon-fill" d="M55 64c-10-8-8-20 1-28 9 8 11 20-1 28z" />
            <path d="M55 64c7-9 12-10 17-11-2 8-7 12-17 11z" />
          </svg>
          <h3>Benessere e bellezza</h3>
          <p>Gestisci i pagamenti di trattamenti e appuntamenti alla reception del tuo centro.</p>
          <a class="button" href="servizio.php?voce=pos-negozio">Vedi il POS per il centro</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <path d="M30 25v-5a10 10 0 0 1 20 0v5" />
            <rect class="sector-icon-fill" x="11" y="25" width="58" height="41" rx="8" />
            <path d="M23 25v41m34-41v41" />
            <rect x="34" y="40" width="13" height="10" rx="2" transform="rotate(-16 40 45)" />
            <path d="M25 67v4m30-4v4" />
          </svg>
          <h3>Turismo e ospitalità</h3>
          <p>Scopri come inviare un link di pagamento per una prenotazione ricevuta a distanza.</p>
          <a class="button" href="servizi.php#clicpay">Scopri i link di pagamento</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <path class="sector-icon-fill" d="M40 43S20 31 20 20c0-10 13-13 20-5 7-8 20-5 20 5 0 11-20 23-20 23z" />
            <path d="m18 59 12-8h14a4 4 0 0 1 0 8h-9m12-2 15-12a4 4 0 0 1 5 6L53 64a12 12 0 0 1-8 3H21" />
            <path class="sector-icon-fill" d="m11 57 7-3 6 15-7 3z" />
          </svg>
          <h3>Enti non profit</h3>
          <p>Valuta un link di pagamento da condividere con chi vuole sostenere la tua raccolta fondi.</p>
          <a class="button" href="servizi.php#clicpay">Scopri ClicPay</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <path class="sector-icon-fill" d="M27 12h16v16h16v16H43v16H27V44H11V28h16z" />
            <rect x="44" y="46" width="17" height="27" rx="8.5" transform="rotate(42 52.5 59.5)" fill="white" />
            <path d="m47 55 12 11" />
          </svg>
          <h3>Farmacie e prodotti sanitari</h3>
          <p>Accetta pagamenti con carta o contactless al banco della tua attività.</p>
          <a class="button" href="servizio.php?voce=pos-negozio">Vedi il POS da banco</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <circle class="sector-icon-fill" cx="30" cy="33" r="21" />
            <path d="m30 25 8 6-3 9H25l-3-9zm0 0V12m8 19 12-5m-15 14 7 11m-17-11-7 11m4-20-12-5" />
            <path d="M47 48h16c6 0 8 5 10 12s-2 12-7 8l-5-5H49l-5 5c-5 4-9-1-7-8s4-12 10-12z" fill="white" />
            <path d="M45 55v7m-3.5-3.5h7m14-3h.1m3 4h.1" />
          </svg>
          <h3>Sport e tempo libero</h3>
          <p>Gestisci i pagamenti di ingressi, corsi e abbonamenti al punto accoglienza.</p>
          <a class="button" href="servizio.php?voce=pos-negozio">Vedi il POS per gli ingressi</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <rect class="sector-icon-fill" x="9" y="19" width="49" height="35" rx="4" />
            <path d="M9 46h49m-29 8v9m9-9v9m-17 0h25" />
            <rect x="53" y="26" width="18" height="38" rx="4" fill="white" />
            <path d="M57 33h10m-5 24h.1" />
          </svg>
          <h3>Elettronica e tecnologia</h3>
          <p>Se vendi anche online, valuta come integrare i pagamenti nel checkout del tuo negozio.</p>
          <a class="button" href="servizio.php?voce=online">Vedi i pagamenti online</a>
        </article>
        <article class="sector-card">
          <svg class="sector-icon" viewBox="0 0 80 80" aria-hidden="true" focusable="false">
            <path class="sector-icon-fill" d="M17 25h46v44H17z" />
            <path d="M13 25h54M12 69h56M26 35h5m8 0h3m8 0h5M26 44h5m8 0h3m8 0h5M34 69V58a6 6 0 0 1 12 0v11" />
            <path d="m40 8 2 4 5 1-3.5 3.5.5 4.5-4-2-4 2 .5-4.5L33 13l5-1z" />
          </svg>
          <h3>Alberghi e pernottamenti</h3>
          <p>Accetta pagamenti alla reception e valuta un link per chiedere un acconto sulla prenotazione.</p>
          <a class="button" href="servizi.php#clicpay">Scopri i pagamenti a distanza</a>
        </article>
      </div>
    </div>
  </section>
  <section class="wrap section steps" id="attivazione" aria-labelledby="come-funziona">
    <h2 id="come-funziona">Come chiedere informazioni</h2>
    <ol role="list">
      <li>
        <span class="step-number" aria-hidden="true">1</span>
        <h3>Lascia i tuoi recapiti</h3>
        <p>Compila il modulo con i dati del referente della tua attività.</p>
      </li>
      <li>
        <span class="step-number" aria-hidden="true">2</span>
        <h3>Raccontaci come incassi</h3>
        <p>Durante il ricontatto, indica dove ricevi i pagamenti e di quali strumenti hai bisogno.</p>
      </li>
      <li>
        <span class="step-number" aria-hidden="true">3</span>
        <h3>Valuta le condizioni</h3>
        <p>Chiedi quali costi si applicano, in quanto tempo riceverai gli accrediti e quali documenti servono.</p>
      </li>
    </ol>
    <a class="button" href="contatti.php">Chiedi informazioni <span aria-hidden="true">↗</span></a>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
