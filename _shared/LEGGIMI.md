# `_shared/` — cuore condiviso dei siti dinamici (dati azienda da API Datalia)

Questo file spiega come un sito usa il "cuore condiviso" `_shared/config.php` per
ricevere i dati aziendali a runtime, sia con la **API vecchia** (`/companies`) sia
con la **API nuova** (`/landing-pages`). Il token resta sempre lato server: il
browser riceve solo HTML già pronto.

## Come è agganciato un sito

Ogni cartella-sito contiene uno **stub** `_config.php` di 2 righe:

```php
<?php
$SITE_DIR = __DIR__;                       // cartella DI QUESTO sito
require dirname(__DIR__, 2) . '/_shared/config.php';
```

`$SITE_DIR` serve perché `.env` e la cache (`.company-cache.json`) restino nella
cartella del singolo sito, **non** in `_shared/`. Per questo NON si usano symlink
(PHP risolverebbe `__DIR__` al path reale, perdendo la cartella del sito).

Le pagine (`index.php`, `contatti.php`, footer, ecc.) includono lo stub e poi usano
le variabili descritte sotto.

## Le due API: quale viene usata?

La scelta è **automatica**, in base alle variabili presenti nel `.env` del sito:

| Variabile nel `.env` | API usata | Endpoint |
|----------------------|-----------|----------|
| `LANDING_PAGE_ID`    | **NUOVA** (consigliata) | `GET /landing-pages/{LANDING_PAGE_ID}` |
| `COMPANY_ID`         | VECCHIA (deprecata, ancora attiva) | `GET /companies/{COMPANY_ID}` |

Se sono presenti entrambe, **`LANDING_PAGE_ID` ha la precedenza**.

File di esempio in questa cartella (copiarli come `.env` **nella cartella del sito**):
- `.env.example.api-vecchia`
- `.env.example.api-nuova`

## Cosa hai a disposizione nelle pagine

### Con l'API VECCHIA (`COMPANY_ID`) — "mondo piatto"

Una variabile per ogni campo azienda, **già resa sicura per l'HTML** (stampala
diretta con `<?= $var ?>`, senza `e()`):

```
$id  $company_name  $nome_commerciale  $parent_id  $azienda_madre  $p_iva
$sede_legale  $sede_operativa  $pec  $email_dpo  $email_supporto
$capitale_sociale  $telefono  $logo_url  $logo2_url  $bpg_customer_id
$bpg_customer_name  $created_at  $updated_at
```

Più:
- `$brand` — nome da mostrare (commerciale se presente, altrimenti ragione sociale).
- `$company` — array grezzo (non pulito) dell'azienda.
- `c('chiave', $default)` — valore grezzo di un campo azienda.
- `e($testo)` — rende sicuro un testo per l'HTML (per valori NON già puliti).
- `$SITO_WEB`, `$OPERATORE_ENERGETICO` — dal `.env`.

### Con l'API NUOVA (`LANDING_PAGE_ID`) — "tre array"

Tre array associativi con valori **già resi sicuri per l'HTML**:

```php
$LANDING_PAGE['nome_portale']   // dati della landing page
$OPERATORE['nome_legale']       // operatore energetico
$COMPANY['company_name']        // azienda intestataria
```

Chiavi disponibili:
- **`$LANDING_PAGE`**: `id, url, titolo, nome_portale, operatore_energetico_id, company_id,
  p_iva, sede_legale, sede_operativa, pec, privacy_version, mostra_consenso_0,
  mostra_consenso_1, mostra_consenso_2, logo_url, logo2_url, settore, campi_form,
  created_at, updated_at`
- **`$OPERATORE`**: `id, nome_marketing, nome_legale, indirizzo, sede_operativa,
  partita_iva, email_supporto, pec, email_dpo, capitale_sociale, telefono,
  numero_rea, logo_url, logo2_url, created_at, updated_at`
- **`$COMPANY`**: stesse chiavi del "mondo piatto" (`company_name`, `p_iva`,
  `sede_legale`, `pec`, ...).

Con l'API nuova **non servono** `SITO_WEB` né `OPERATORE_ENERGETICO`: l'URL del
sito è in `$LANDING_PAGE['url']` e i dati operatore sono in `$OPERATORE[...]`.

Esempio di stampa:
```php
<p>P.IVA <?= $COMPANY['p_iva'] ?> — <?= $LANDING_PAGE['sede_legale'] ?></p>
<?php if ($LANDING_PAGE['mostra_consenso_0']): ?> ...consenso commerciale... <?php endif; ?>
```

### Campi del form lead configurabili per landing (`$CAMPI_FORM`)

Ogni landing può raccogliere campi in più oltre a nome, cellulare ed email
(`GET /landing-pages/{id}` → `landing_page.campi_form`, solo i campi **attivi**,
nell'ordine in cui mostrarli). `config.php` li espone già normalizzati in
`$CAMPI_FORM`: lista di `['chiave', 'label', 'gruppo', 'obbligatorio', 'opzioni']`,
valori **grezzi** (stampare con `e()`). Senza configurazione, o con l'API vecchia,
contiene i campi storici: `nome_cognome` e `telefono` obbligatori, `email` facoltativa.
`$LANDING_PAGE['settore']` è il settore della landing (`energia`, `telefonia`, ...).

```php
<?php foreach ($CAMPI_FORM as $f): if (in_array($f['chiave'], ['nome_cognome', 'telefono', 'email'], true)) continue; ?>
  <label><?= e($f['label']) ?><?= $f['obbligatorio'] ? ' *' : '' ?></label>
  <?php if ($f['opzioni']): ?>
    <select name="<?= e($f['chiave']) ?>" <?= $f['obbligatorio'] ? 'required' : '' ?>>
      <option value=""></option>
      <?php foreach ($f['opzioni'] as $o): ?><option value="<?= e($o) ?>"><?= e($o) ?></option><?php endforeach; ?>
    </select>
  <?php else: ?>
    <input name="<?= e($f['chiave']) ?>" <?= $f['obbligatorio'] ? 'required' : '' ?>>
  <?php endif; ?>
<?php endforeach; ?>
```

Il proxy `lead_proxy.php` inoltra a `POST /lead`, oltre ai campi storici, **solo** le
chiavi dell'elenco `dbc2_lead_extra_fields()` (`_shared/dbc2_lib.php`), con gli spazi ai
bordi tolti; i campi vuoti non vengono inviati. Obbligatorietà e formato li verifica
l'API (422 con il dettaglio in `errors.<chiave>`); un campo non attivo sulla landing
viene ignorato. Se la landing usa `nome` + `cognome` al posto di `nome_cognome`, basta
inviare quelli. `lead-form.js` deve mettere questi campi nel JSON con la stessa chiave.

### Siti su un'altra istanza DBC2 (`DBC2_ISTANZA`)

Le istanze DBC2 sono due: **DBC2** (default, quella di tutti i siti) e **VS**
(oggi `Datalia/pedaggiopratico.it` e `Datalia/viaggiasenzasoste.it`). Un sito su VS lo
dichiara nel suo `.env` versionato, **senza segreti**:

```
DBC2_ISTANZA=VS
LANDING_PAGE_ID=<id della landing SU VS>
```

URL e token di VS stanno nell'ambiente del server, accanto a quelli default (che non cambiano):

```ini
env[DBC2_API_BASE_VS] = "https://<istanza-vs>/api"
env[DBC2_TOKEN_VS]    = "N|xxxxxxxx..."
```

(virgolette obbligatorie, poi restart di php-fpm). La scelta la fa `dbc2_api_config()`
(`_shared/dbc2_lib.php`), usata sia da `config.php` sia da `lead_proxy.php`.

- **Gli ID sono per istanza**: la landing 2 di VS non è la landing 2 di DBC2.
- **Fail closed**: se `DBC2_ISTANZA` è impostata ma `DBC2_API_BASE_<ISTANZA>` o
  `DBC2_TOKEN_<ISTANZA>` mancano, il sito **non** ripiega sull'istanza default (mostrerebbe i
  dati legali di un'altra landing e manderebbe lì i lead). Il sito usa la cache o i valori
  vuoti, il proxy risponde 500 e l'errore finisce nel log PHP.
- Per una terza istanza basta un altro nome (lettere, cifre, `_`), senza toccare il codice.
- Audit: `_shared/audit.php` legge `DBC2_ISTANZA` di ogni sito e usa
  `DBC2_API_BASE_<ISTANZA>` / `DBC2_TOKEN_<ISTANZA>` (ambiente o `_shared/.env`).
- Dopo aver cambiato istanza o ID, cancella `.company-cache.json` del sito.

## I due "mondi" sono a specchio (importante)

Per non incontrare mai variabili indefinite nelle pagine:

- **API vecchia attiva** → le variabili piatte sono valorizzate; i tre array
  `$LANDING_PAGE / $OPERATORE / $COMPANY` esistono comunque con **tutte le chiavi**
  ma **valori stringa vuota** `''`.
- **API nuova attiva** → i tre array sono valorizzati; le variabili piatte
  (`$p_iva`, `$company_name`, ...) e `$company` esistono ma valgono `''`
  (di conseguenza `$brand` ricade sul fallback "La nostra azienda").

In breve: **una pagina pensata per il mondo piatto** funziona con `COMPANY_ID`;
**una pagina pensata per i tre array** funziona con `LANDING_PAGE_ID`.

## Note tecniche

- **Tipi**: i valori degli array/piatti sono stringhe già pulite per l'HTML. I
  booleani diventano `'1'` (true) / `''` (false), gli interi diventano stringhe,
  i `null` diventano `''`. Per i flag `mostra_consenso_*` un `if (...)` funziona
  comunque (`''` è falso, `'1'` è vero).
- **Cache**: la risposta è messa in cache su file `.company-cache.json` nella
  cartella del sito (TTL 1 ora). Se l'API non risponde, il sito continua a
  funzionare con l'ultima copia valida. Per forzare un aggiornamento, cancella
  quel file.
  La cache viene usata **solo se è della risorsa configurata ora** (`landing_page.id`
  = `LANDING_PAGE_ID`, oppure `id` = `COMPANY_ID`): dopo un cambio di ID nel `.env`
  una cache vecchia viene ignorata, anche come fallback (vale anche per `lead_proxy.php`).
- **Token lato server**: metti `DBC2_TOKEN` nel `.env` **oppure** come variabile
  di sistema (PHP-FPM `env[]`, Apache `SetEnv`/`envvars`). Vedi i commenti in
  testa a `config.php`. Lo stesso token serve anche al **proxy del form contatti**
  (`lead.php` → `_shared/lead_proxy.php` → `POST {DBC2_API_BASE}/lead`): l'API `/lead`
  richiede il Bearer, quindi il browser non la chiama mai direttamente.
  Il token vale solo per `GET /landing-pages/{id}` e `POST /lead` e solo per le landing
  per cui è stato emesso; può scadere (→ 401) ed essere **limitato agli IP del server**:
  se cambiate server/hosting avvisate DBContatti **prima**. Facoltativa:
  `DBC2_IP_HEADER` (es. `HTTP_CF_CONNECTING_IP`) se i siti finiscono dietro un CDN.
- **Debug**: in `config.php` metti `DEBUG_MODE = true` solo per diagnosi (stampa
  righe `[DEBUG]` in pagina, inclusa quale API viene usata).

## Compatibilità

L'API vecchia (`fetch_company`/`load_company`) resta **definita e funzionante**:
i siti esistenti basati su `COMPANY_ID` continuano a funzionare **senza modifiche**.
