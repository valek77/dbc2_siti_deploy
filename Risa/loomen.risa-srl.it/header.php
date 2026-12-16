<?php
/**
 * header.php — testata comune a tutte le pagine Loomen.
 *
 * Sito DINAMICO su API NUOVA (/landing-pages): brand e logo arrivano dagli array
 * $LANDING_PAGE / $OPERATORE popolati da _shared/config.php. I valori degli array
 * sono GIA' resi sicuri per l'HTML (stampare con <?= ... ?>, senza e()).
 *
 * Prima dell'include ogni pagina puo' impostare:
 *   $pageTitle        -> titolo specifico (facoltativo; default = brand)
 *   $pageDescription  -> meta description (facoltativo)
 *   $pageHead         -> HTML extra nel <head>, es. <style> (facoltativo)
 *   $headerOverHero   -> testata sovrapposta al banner della pagina (facoltativo)
 *   $headerPrefix     -> HTML extra tra <body> e <header> (es. la top-bar dell'index)
 */
if (!isset($LANDING_PAGE)) {
    require __DIR__ . '/_config.php';
}
$logoHeader = $OPERATORE['logo_url'] ?: ($OPERATORE['logo2_url'] ?: $LANDING_PAGE['logo_url']);
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php
    if (isset($pageTitle) && $pageTitle !== '') {
        echo e($pageTitle) . ' — ' . $brandName;        // pagine interne: "Titolo pagina — Brand"
    } elseif ($LANDING_PAGE['titolo'] !== '') {
        echo $LANDING_PAGE['titolo'];                     // homepage: titolo della landing (gia' pulito per HTML)
    } else {
        echo $brandName;
    }
?></title>
<?php if (!empty($pageDescription)) { ?>
  <meta name="description" content="<?= e($pageDescription) ?>">
<?php } ?>
  <link rel="icon" type="image/png" sizes="64x64" href="loomen-favicon.png">
  <link rel="stylesheet" href="style.css">
<?php if (!empty($pageHead)) {
    echo $pageHead;
} ?>
</head>
<body>

<?php if (!empty($headerPrefix)) {
    echo $headerPrefix;
} ?>
  <header class="main-header<?= !empty($headerOverHero) ? ' main-header--over-hero' : '' ?>">
    <div class="header-inner">
      <a href="index.php" class="logo" aria-label="<?= $brandName ?> – Home">
        <?php if (!empty($headerOverHero)): ?>
        <img class="logo-white" src="loomen-logo-bianco.webp" alt="">
        <?php endif; ?>
        <?php if ($logoHeader !== ''): ?>
        <img class="logo-color" src="<?= $logoHeader ?>" alt="">
        <?php else: ?>
        <span class="logo-color"><?= $brandName ?></span>
        <?php endif; ?>
      </a>
      <button type="button" class="menu-toggle" aria-label="Apri menu" aria-controls="site-menu" aria-expanded="false" aria-haspopup="dialog">
        <span class="menu-bars" aria-hidden="true"></span>
      </button>
    </div>
  </header>

  <dialog class="site-menu" id="site-menu" aria-label="Menu di navigazione">
    <div class="container site-menu-inner">
      <div class="site-menu-top">
        <a href="index.php" aria-label="<?= $brandName ?> – Home">
          <img src="loomen-logo-bianco.webp" width="140" height="41" alt="">
        </a>
        <form method="dialog">
          <button type="submit" class="menu-toggle menu-close" aria-label="Chiudi menu" autofocus>
            <span class="menu-bars" aria-hidden="true"></span>
          </button>
        </form>
      </div>
      <nav class="site-menu-nav" aria-label="Navigazione principale">
        <div class="site-menu-primary">
          <a href="index.php"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Home</a>
          <a href="chi-siamo.php"<?= $currentPage === 'chi-siamo.php' ? ' aria-current="page"' : '' ?>>Scopri Loomen</a>
          <a href="tariffe.php"<?= $currentPage === 'tariffe.php' ? ' aria-current="page"' : '' ?>>Offerte</a>
          <a href="index.php#domande-frequenti">Domande frequenti</a>
          <a href="contatti.php"<?= $currentPage === 'contatti.php' ? ' aria-current="page"' : '' ?>>Contatti</a>
        </div>
      </nav>
    </div>
  </dialog>

  <script>
    (() => {
      const header = document.querySelector('.main-header');
      const toggle = header.querySelector('.menu-toggle');
      const menu = document.getElementById('site-menu');

      toggle.addEventListener('click', () => {
        menu.showModal();
        toggle.setAttribute('aria-expanded', 'true');
      });
      menu.addEventListener('close', () => toggle.setAttribute('aria-expanded', 'false'));
      menu.addEventListener('click', event => {
        if (event.target.closest('a')) menu.close();
      });
      window.addEventListener('pagehide', () => {
        if (menu.open) menu.close();
      });

      if (header.classList.contains('main-header--over-hero')) {
        const syncHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
        syncHeader();
        window.addEventListener('scroll', syncHeader, { passive: true });
        window.addEventListener('pageshow', syncHeader);
      }
    })();
  </script>
