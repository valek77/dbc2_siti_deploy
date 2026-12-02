<?php
require __DIR__ . '/_config.php';
$guides = require __DIR__ . '/_guide-servizi.php';
$slug = $_GET['voce'] ?? '';
$guide = is_string($slug) ? ($guides[$slug] ?? null) : null;

if ($guide === null) {
    http_response_code(404);
}

$pageTitle = $guide['title'] ?? 'Servizio non trovato';
$pageDescription = $guide['intro'] ?? '';
include __DIR__ . '/header.php';
?>
<main class="detail<?= $guide !== null ? ' detail-' . e($slug) : '' ?>">
  <header class="detail-hero">
    <div class="wrap detail-hero-grid">
      <div class="detail-copy">
        <a class="detail-back" href="servizi.php">← Tutti i servizi</a>
        <h1><?= e($pageTitle) ?></h1>
        <?php if ($guide !== null) { ?>
        <p><?= e($guide['intro']) ?></p>
        <?php } ?>
      </div>
      <?php if ($guide !== null) { ?>
      <figure class="detail-photo">
        <img src="<?= e($guide['image'][0]) ?>" alt="<?= e($guide['image'][1]) ?>" fetchpriority="high">
      </figure>
      <?php } ?>
    </div>
  </header>
  <?php if ($guide !== null) { ?>
  <div class="wrap detail-body">
    <section class="detail-instructions">
      <h2><?= e($guide['section']) ?></h2>
      <ol class="detail-steps">
        <?php foreach ($guide['steps'] as [$title, $description]) { ?>
        <li data-reveal>
          <div>
            <h3><?= e($title) ?></h3>
            <p><?= e($description) ?></p>
          </div>
        </li>
        <?php } ?>
      </ol>
    </section>
    <aside class="detail-audience" data-reveal>
      <h2>A chi è rivolto</h2>
      <p><?= e($guide['audience']) ?> Verifica durante il ricontatto se il servizio è disponibile per la tua azienda.</p>
      <div class="detail-actions">
        <a class="button" href="contatti.php">Richiedi l’attivazione <span aria-hidden="true">↗</span></a>
        <a href="servizi.php">Scopri tutti i servizi</a>
      </div>
    </aside>
  </div>
  <?php } ?>
</main>
<?php include __DIR__ . '/footer.php'; ?>
