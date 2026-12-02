<?php
$brandName = 'Pedaggio Pratico';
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
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="wrap header-inner">
      <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true"></span><span>Pedaggio<br>Pratico</span></a>
      <nav aria-label="Navigazione principale">
        <a href="servizi.php"<?= ($pageTitle ?? '') === 'Servizi' ? ' aria-current="page"' : '' ?>>Servizi</a>
        <a href="chi-siamo.php"<?= ($pageTitle ?? '') === 'Chi siamo' ? ' aria-current="page"' : '' ?>>Chi siamo</a>
        <a class="button button-outline" href="contatti.php">Richiedi l’attivazione <span aria-hidden="true">↗</span></a>
      </nav>
    </div>
  </header>
