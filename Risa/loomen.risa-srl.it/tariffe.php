<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Offerte Luce e Gas';
$pageDescription = 'Offerte ' . $brandName . ' luce e gas a prezzo fisso per la casa e indicizzate per le imprese.';
$headerOverHero = true;
include __DIR__ . '/header.php';

// Le grafiche sono abbinate agli ID Datalia. Se cambiano i corrispettivi,
// la scheda usa le condizioni aggiornate ricevute dall'API.
$offerArtwork = [
    664635882 => ['loomen-casa-luce.webp', '€ 0,21kWh', '252,00 € / POD', 'Offerta luce domestica. Loomen Casa Fissa Luce. Corrispettivo al consumo: 0,21 €/kWh. Corrispettivo annuo: 252,00 € per POD, fisso per 12 mesi. Energia elettrica 100% green. Nessun costo nascosto.'],
    101868678 => ['loomen-casa-gas.webp', '0,99 €/Smc', '252,00 € / PDR', 'Offerta gas domestica. Loomen Casa Fissa Gas. Corrispettivo al consumo: 0,99 €/Smc. Corrispettivo annuo: 252,00 € per PDR, fisso per 12 mesi. Nessun costo nascosto.'],
    235326289 => ['loomen-business-luce.webp', '0,035 €/kWh', '252,00 € / POD', 'Offerta luce business. Loomen Energia Business Luce. Prezzo indicizzato al PUN Index GME più 0,035 €/kWh. Corrispettivo annuo: 252,00 € per POD, fisso per 12 mesi. Energia elettrica 100% green. Nessun costo nascosto.'],
    371975709 => ['loomen-business-gas.webp', '0,15 €/Smc', '252,00 € / PDR', 'Offerta gas business. Loomen Energia Business Gas. Prezzo indicizzato al PSV più 0,15 €/Smc. Corrispettivo annuo: 252,00 € per PDR, fisso per 12 mesi. Nessun costo nascosto.'],
];
$artworkOrder = array_flip(array_keys($offerArtwork));
usort($OFFERTE, static function ($first, $second) use ($artworkOrder): int {
    return ($artworkOrder[$first['id']] ?? PHP_INT_MAX) <=> ($artworkOrder[$second['id']] ?? PHP_INT_MAX);
});

$requestedProfile = $_GET['profilo'] ?? '';
$profile = in_array($requestedProfile, ['casa', 'business'], true) ? $requestedProfile : 'all';

// Tipologie distinte presenti nelle offerte dell'API (per i filtri). Il valore
// e' gia' formattato Title Case da _shared (es. "Luce Residenziale").
$tipologie = [];
foreach ($OFFERTE as $o) {
    $t = $o['tipologia'];
    if ($t !== '' && !in_array($t, $tipologie, true)) {
        $tipologie[] = $t;
    }
}

$availableProfiles = [];
foreach ($tipologie as $type) {
    $offerProfile = stripos($type, 'business') !== false ? 'business' : 'casa';
    $availableProfiles[$offerProfile] = true;
}
if (count($tipologie) < 2 || !isset($availableProfiles[$profile])) {
    $profile = 'all';
}

// I frammenti delle offerte arrivano dall'API e possono contenere emoji.
// Le rimuoviamo prima della visualizzazione per mantenere una grafica uniforme.
$stripOfferEmoji = static function ($value): string {
    return preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}\x{200D}]/u', '', (string) $value) ?? (string) $value;
};
?>

<style>
  .offers-page .offers-grid { max-width: 1080px; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; }
  .offers-page .offer-card { border: 1px solid rgba(35,79,153,.12); box-shadow: 0 12px 36px rgba(24,44,85,.1); }
  .offers-page .offer-card:hover { transform: translateY(-8px); box-shadow: 0 22px 52px rgba(24,44,85,.18); }
  .offers-page .offer-card[hidden] { display: none; }
  .offers-page .offer-artwork { width: 100%; height: auto; }
  .offers-page .offer-artwork-actions { margin-top: auto; padding: 0 20px 20px; }
  .offers-page .offer-ribbon.luce-res,
  .offers-page .offer-ribbon.gas-res { background: var(--grad-brand-dark); }
  .offers-page .offer-ribbon { display: flex; align-items: center; gap: 10px; padding: 15px 22px; }
  .offers-page .offer-ribbon::before { content: ''; width: 9px; height: 9px; border-radius: 50%; background: rgba(255,255,255,.9); box-shadow: 0 0 0 5px rgba(255,255,255,.14); }
  .offers-page .offer-body { padding: 30px; }
  .offers-page .offer-price-box { border: 1px solid rgba(35,79,153,.14); background: linear-gradient(135deg, var(--primary-xlight), #fff); box-shadow: inset 0 1px 0 rgba(255,255,255,.8); }
  .offers-page .offer-feats { padding: 14px 16px; border-radius: var(--r-md); background: #fbfcfd; border: 1px solid var(--line); }
  .offers-page .offer-body .offer-feats { list-style: disc; padding-left: 36px; }
  .offers-page .offer-body .offer-feats li { display: list-item; }
  .offers-page .offer-body .offer-feats li::before { content: none; }
  .offers-page .offer-body > p:not(.offer-type) { position: relative; margin: 0 0 12px; padding-left: 22px; color: var(--muted); line-height: 1.6; }
  .offers-page .offer-body > p:not(.offer-type)::before { content: '•'; position: absolute; left: 4px; top: 0; color: var(--primary); font-size: 22px; font-weight: 800; line-height: 1.35; }
  .offers-page .offer-cta { margin-top: 12px; box-shadow: 0 8px 20px rgba(35,79,153,.2); }
  .offers-page .tab-bar { padding: 7px; border-radius: var(--r-pill); background: var(--bg-soft); border: 1px solid var(--line); gap: 6px; }
  .offers-page .tab-btn { border-radius: var(--r-pill); }
  @media (max-width: 720px) { .offers-page .offers-grid { grid-template-columns: minmax(0, 400px); } .offers-page .tab-bar { border-radius: var(--r-lg); flex-wrap: wrap; } }
</style>

<main class="offers-page">

  <section class="page-hero brand-hero" aria-labelledby="offers-title">
    <div class="inner">
      <img class="brand-hero-logo" src="loomen-logo-bianco.webp" alt="Loomen — l’energia in persona" width="660" height="194" fetchpriority="high">
      <h1 id="offers-title">Offerte luce e gas</h1>
      <p>Prezzo fisso per la casa, soluzioni indicizzate per la tua impresa. Scopri i costi e le condizioni di ogni offerta.</p>
      <a class="btn-primary brand-hero-cta" href="#offerte">Esplora le offerte <span aria-hidden="true">↓</span></a>
    </div>
  </section>

  <!-- OFFERS -->
  <section class="section" id="offerte" aria-label="Offerte disponibili">
    <div class="container">

      <?php if (count($tipologie) > 1): ?>
      <div class="tab-bar" id="tab-bar" role="group" aria-label="Filtra le offerte">
        <?php foreach (['all' => 'Tutte le offerte', 'casa' => 'Casa', 'business' => 'Impresa'] as $filter => $label): ?>
        <?php if ($filter === 'all' || isset($availableProfiles[$filter])): ?>
        <button type="button" class="tab-btn<?= $profile === $filter ? ' active' : '' ?>" data-filter="<?= $filter ?>" aria-pressed="<?= $profile === $filter ? 'true' : 'false' ?>"><?= $label ?></button>
        <?php endif; ?>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <!-- Griglia offerte (renderizzata lato server dai dati dell'API) -->
      <div class="offers-grid" id="offers-grid">
        <?php if (empty($OFFERTE)): ?>
        <p style="color: var(--muted);">Nessuna offerta disponibile al momento.</p>
        <?php else: foreach ($OFFERTE as $o):
            $artwork = $offerArtwork[$o['id']] ?? null;
            if ($artwork !== null) {
                $price = html_entity_decode(strip_tags(implode(' ', $o['caratteristiche_evidenza'])), ENT_QUOTES, 'UTF-8');
                $fee = html_entity_decode(strip_tags($o['footer']), ENT_QUOTES, 'UTF-8');
                if (!str_contains($price, $artwork[1]) || !str_contains($fee, $artwork[2])) {
                    $artwork = null;
                }
            }
            $isGas = (stripos($o['tipologia'], 'gas') !== false);
        ?>
        <?php $offerProfile = stripos($o['tipologia'], 'business') !== false ? 'business' : 'casa'; ?>
        <article class="offer-card" data-profile="<?= $offerProfile ?>"<?= $profile !== 'all' && $profile !== $offerProfile ? ' hidden' : '' ?>>
          <?php if ($artwork !== null): ?>
          <img class="offer-artwork" src="<?= e($artwork[0]) ?>" alt="<?= e($artwork[3]) ?>" width="932" height="698" loading="lazy">
          <div class="offer-artwork-actions">
          <?php else: ?>
          <div class="offer-ribbon <?= $isGas ? 'gas-res' : 'luce-res' ?>"><?= e($o['tipologia']) ?></div>
          <div class="offer-body">
            <?php if ($OPERATORE['logo_url'] !== ''): ?>
            <div class="offer-operator">
              <span>Fornitore</span>
              <img src="<?= $OPERATORE['logo_url'] ?>" alt="<?= $OPERATORE['nome_marketing'] ?>" loading="lazy">
            </div>
            <?php endif; ?>

            <?php /* titolo/sottotitolo: FRAMMENTI HTML grezzi dall'API */ ?>
            <?= $stripOfferEmoji($o['titolo']) ?>
            <?php if ($o['sottotitolo'] !== ''): ?>
            <div class="offer-type"><?= $stripOfferEmoji($o['sottotitolo']) ?></div>
            <?php endif; ?>

            <?php if (!empty($o['caratteristiche_evidenza'])): ?>
            <div class="offer-price-box">
              <?php foreach ($o['caratteristiche_evidenza'] as $ev) {
                  echo $stripOfferEmoji($ev); // frammento HTML grezzo (h3 prezzo / p bollettino)
              } ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($o['caratteristiche'])): ?>
            <?php foreach ($o['caratteristiche'] as $c) {
                echo $stripOfferEmoji($c); // frammento HTML grezzo (<ul class="offer-feats"><li>...</li></ul>)
            } ?>
            <?php endif; ?>

            <?php if ($o['footer'] !== ''): ?>
            <div class="offer-note"><?= $stripOfferEmoji($o['footer']) ?></div>
            <?php endif; ?>

          <?php endif; ?>
            <a class="offer-cta" href="contatti.php?offerta=<?= rawurlencode((string) $o['id']) ?>#form">Richiedi informazioni<span class="visually-hidden"> su <?= e($o['nome']) ?></span></a>
          </div>
        </article>
        <?php endforeach; endif; ?>
      </div>

    </div>
  </section>

  <!-- GLOSSARIO — dark section -->
  <section class="section offers-explained" id="glossario">
    <div class="container">
      <div class="section-head">
        <h2 class="section-title">Come funzionano le tariffe</h2>
        <p class="section-sub">Nelle offerte a prezzo fisso il corrispettivo al consumo è definito dal contratto. Nelle offerte indicizzate, il corrispettivo segue un indice di mercato a cui si aggiunge il contributo al consumo indicato nella scheda.</p>
      </div>
      <div class="glossary-grid">
        <div class="glossary-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4.09 12.11A1 1 0 005 14h7l-1 8 8.91-10.11A1 1 0 0019 10h-7l1-8z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg></div>
          <h4>PUN (Luce)</h4>
          <p>Prezzo Unico Nazionale: il costo dell'energia elettrica sul mercato all'ingrosso italiano, aggiornato ogni mese.</p>
        </div>
        <div class="glossary-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2s-5 6-5 11a5 5 0 1010 0c0-2-1-3.5-2-5 0 1.5-1 2-2 2 0-2 1-4-1-8z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg></div>
          <h4>PSV (Gas)</h4>
          <p>Punto di Scambio Virtuale: il prezzo di riferimento del gas naturale sul mercato italiano, aggiornato mensilmente.</p>
        </div>
        <div class="glossary-card">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none"><path d="M3 3v18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M7 14l4-4 4 4 5-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
          <h4>Spread</h4>
          <p>Quota fissa aggiunta al prezzo di mercato, definita in contratto.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section offers-contact">
    <div class="container">
      <h2 class="section-title" style="margin-bottom:16px;">Non sai quale offerta fa per te?</h2>
      <p style="font-size:18px; color:var(--muted); max-width:560px; margin:0 auto 36px; line-height:1.7;">Tieni a portata di mano la bolletta. Un consulente ti aiuterà a capire i costi e a confrontare le offerte.</p>
      <a href="contatti.php#form" class="btn-primary">Consulenza gratuita <span aria-hidden="true">→</span></a>
    </div>
  </section>

</main>

<?php
$pageScripts = <<<'HTML'
  <script>
    // Filtro delle offerte renderizzate lato server.
    (function () {
      const cards = Array.from(document.querySelectorAll('#offers-grid .offer-card'));

      const tabBar = document.getElementById('tab-bar');
      if (tabBar) {
        tabBar.addEventListener('click', function (e) {
          const btn = e.target.closest('.tab-btn');
          if (!btn) return;
          tabBar.querySelectorAll('.tab-btn').forEach(button => {
            const active = button === btn;
            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', String(active));
          });
          const filter = btn.dataset.filter;
          cards.forEach(card => {
            card.hidden = filter !== 'all' && card.dataset.profile !== filter;
          });
        });
      }

    })();
  </script>
HTML;
include __DIR__ . '/footer.php';
?>
