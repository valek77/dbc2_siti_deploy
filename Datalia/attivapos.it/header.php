<?php
$brandName = 'AttivaPos';
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?><?= $brandName ?></title>
<?php if (!empty($pageDescription)) { ?>
  <meta name="description" content="<?= e($pageDescription) ?>">
<?php } ?>
  <link rel="icon" href="favicon.ico" sizes="16x16 32x32 48x48">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="wrap header-inner">
      <a class="brand" href="index.php"><img src="logo-attivapos-trasparente.webp" alt="<?= e($brandName) ?>" width="1086" height="362"></a>
      <nav aria-label="Navigazione principale">
        <a href="servizi.php"<?= (($pageTitle ?? '') === 'Servizi' || isset($guide)) ? ' aria-current="page"' : '' ?>>Servizi</a>
        <a href="chi-siamo.php"<?= ($pageTitle ?? '') === 'Chi siamo' ? ' aria-current="page"' : '' ?>>Chi siamo</a>
        <a class="button button-outline" href="contatti.php"<?= ($pageTitle ?? '') === 'Chiedi informazioni' ? ' aria-current="page"' : '' ?>>Chiedi informazioni <span aria-hidden="true">↗</span></a>
      </nav>
    </div>
  </header>
<?php if (isset($backFallback)) { ?>
  <nav class="page-navigation" aria-label="Navigazione della pagina">
    <div class="wrap">
      <a class="page-back" href="<?= e($backFallback) ?>" data-back-link>
        <span aria-hidden="true">←</span> Indietro
      </a>
    </div>
  </nav>
<?php } ?>
