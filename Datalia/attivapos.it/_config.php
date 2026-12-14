<?php
// Stub per-sito: il cuore condiviso vive in _shared/config.php nella root del repo.
// $SITE_DIR (cartella di QUESTO sito) serve a leggere .env e a scrivere la cache qui,
// non in _shared/. Per questo NON si usano symlink (PHP risolve __DIR__ al target reale).
$SITE_DIR = __DIR__;
require dirname(__DIR__, 2) . '/_shared/config.php';

// Anagrafica pubblica del sito: dall'API (istanza VS, blocco "company" di
// GET /landing-pages/{LANDING_PAGE_ID}), valori già puliti per l'HTML ('' se il
// campo non è compilato in DBC2). La usano footer, informativa, contatti e condizioni.
$siteCompany = [];
foreach (['company_name', 'sede_legale', 'p_iva', 'numero_rea', 'email_supporto', 'email_dpo', 'pec'] as $campo) {
    $siteCompany[$campo] = $COMPANY[$campo];
}
