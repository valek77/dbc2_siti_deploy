<?php
// Dati legali dall'API (vedi $siteCompany in _config.php): solo quelli compilati.
$legalFields = [
    'company_name' => '',
    'sede_legale' => 'Sede legale ',
    'p_iva' => 'P. IVA e C.F. ',
    'numero_rea' => 'REA ',
    'pec' => 'PEC ',
];
$legalParts = [];
foreach ($legalFields as $field => $label) {
    if ($siteCompany[$field] !== '') {
        $legalParts[] = $label . $siteCompany[$field];
    }
}
?>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-inner">
      <div>
        <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true"></span><span>Pedaggio<br>Pratico</span></a>
        <p>Richieste di attivazione del telepedaggio per aziende</p>
      </div>
      <nav aria-label="Informazioni sul sito">
        <a href="chi-siamo.php">Chi siamo</a>
        <a href="servizi.php">Servizi</a>
        <a href="contatti.php">Contatti</a>
        <a href="privacy-policy.php">Privacy</a>
        <a href="cookie-policy.php">Cookie</a>
        <a href="condizioni-utilizzo.php">Condizioni di utilizzo</a>
      </nav>
    </div>
    <p class="legal-line">&copy; <?= date('Y') ?> <?= $brandName ?><?= $legalParts ? ' · ' . implode(' · ', $legalParts) : '' ?></p>
  </div>
</footer>
<?php if (!empty($pageScripts)) { echo $pageScripts; } ?>
<script src="cb.js" defer></script>
<script src="motion.js" defer></script>
</body>
</html>
