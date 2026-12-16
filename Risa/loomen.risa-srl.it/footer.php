<?php
$logoFooter = $OPERATORE['logo2_url'] ?: ($OPERATORE['logo_url'] ?: $LANDING_PAGE['logo2_url']);
?>

  <footer class="main-footer">
    <div class="container">
      <div class="footer-brand-row">
        <a href="index.php" class="logo">
          <?php if ($logoFooter !== ''): ?>
          <img src="<?= $logoFooter ?>" alt="<?= $brandName ?> – Home">
          <?php else: ?>
          <?= $brandName ?>
          <?php endif; ?>
        </a>
        <a class="footer-contact-link" href="contatti.php#form">Parla con un consulente <span aria-hidden="true">→</span></a>
      </div>
      <div class="footer-grid">
        <div class="footer-col">
          <h2><?= $brandName ?></h2>
          <p>Venditore e titolare del trattamento</p>
          <?php if ($OPERATORE['indirizzo'] !== ''): ?><p><?= $OPERATORE['indirizzo'] ?></p><?php endif; ?>
          <?php if ($OPERATORE['partita_iva'] !== ''): ?><p>P.IVA <?= $OPERATORE['partita_iva'] ?></p><?php endif; ?>
          <?php if ($OPERATORE['email_dpo'] !== ''): ?><p>DPO / RPD <a href="mailto:<?= $OPERATORE['email_dpo'] ?>"><?= $OPERATORE['email_dpo'] ?></a></p><?php endif; ?>
        </div>
        <div class="footer-col">
          <h2>Servizio clienti</h2>
          <?php if ($OPERATORE['telefono'] !== ''): ?><p><a href="tel:<?= preg_replace('/[^+0-9]/', '', $OPERATORE['telefono']) ?>"><?= $OPERATORE['telefono'] ?></a></p><?php endif; ?>
          <?php if ($OPERATORE['email_supporto'] !== ''): ?><p><a href="mailto:<?= $OPERATORE['email_supporto'] ?>"><?= $OPERATORE['email_supporto'] ?></a></p><?php endif; ?>
          <?php if ($OPERATORE['pec'] !== ''): ?><p>PEC <a href="mailto:<?= $OPERATORE['pec'] ?>"><?= $OPERATORE['pec'] ?></a></p><?php endif; ?>
        </div>
        <nav class="footer-col" aria-label="Informazioni e offerte">
          <h2>Scopri Loomen</h2>
          <a href="chi-siamo.php">Chi siamo</a>
          <a href="tariffe.php">Tutte le offerte</a>
          <a href="tariffe.php?profilo=casa#offerte">Offerte per la casa</a>
          <a href="tariffe.php?profilo=business#offerte">Offerte per le imprese</a>
        </nav>
      </div>
      <nav class="footer-legal-links" aria-label="Informazioni legali">
        <a href="privacy-policy.php">Privacy Policy</a>
        <a href="cookie-policy.php">Cookie Policy</a>
        <a href="condizioni-utilizzo.php">Condizioni di utilizzo</a>
        <a href="trasparenza-commerciale.php">Trasparenza commerciale</a>
      </nav>
    </div>
  </footer>

<?php if (!empty($pageScripts)) {
    echo $pageScripts;
} ?>
<script src="cb.js"></script>
</body>
</html>
