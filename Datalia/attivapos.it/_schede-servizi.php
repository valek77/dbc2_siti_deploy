<div class="card-grid guide-cards product-cards">
  <?php foreach ($guides as $slug => $guide) { ?>
  <article class="card" data-reveal>
    <?php if (isset($guide['image'])) { ?>
    <div class="product-card-media product-card-media-<?= e($slug) ?>">
      <img src="<?= e($guide['image']) ?>" alt="<?= e($guide['image_alt']) ?>" loading="lazy">
    </div>
    <?php } ?>
    <h3><?= e($guide['title']) ?></h3>
    <p><?= e($guide['intro']) ?></p>
    <a href="servizio.php?voce=<?= e($slug) ?>">Scopri <?= e($guide['title']) ?> <span aria-hidden="true">→</span></a>
  </article>
  <?php } ?>
</div>
