<?php
/**
 * _shared/dbc2_lib.php — funzioni PURE condivise (lettura .env + chiamate API Datalia).
 *
 * Estratte da _shared/config.php per poter essere riusate SENZA eseguire il
 * codice globale di config.php (che effettua il fetch del sito che lo include).
 * Le usa sia il runtime dei siti (config.php) sia il tool di audit (audit.php).
 *
 * Questo file contiene SOLO definizioni di funzione e nessun side-effect:
 * includerlo è sempre sicuro. La logica HTTP/env è identica a quella storica di
 * config.php, così l'audit "vede" esattamente i dati che vede il sito.
 */

if (!function_exists('log_debug')) {
    /**
     * Log diagnostico. Stampa solo se la costante DEBUG_MODE è definita e true
     * (lo è nel runtime di config.php; nel tool di audit resta silenziosa).
     */
    function log_debug($msg)
    {
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            echo "[DEBUG] " . htmlspecialchars($msg) . "<br>\n";
        }
    }
}

if (!function_exists('load_env')) {
    /** Legge un file .env "CHIAVE=valore" (una per riga) in un array associativo. */
    function load_env($path)
    {
        $vars = [];
        if (!is_file($path)) {
            return $vars;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue; // riga vuota o commento
            }
            list($key, $value) = explode('=', $line, 2);
            $vars[trim($key)] = trim($value);
        }
        return $vars;
    }
}

if (!function_exists('clean_env_value')) {
    /**
     * Ripulisce il valore di una variabile: toglie spazi ai bordi e un'eventuale
     * coppia di virgolette (singole o doppie).
     */
    function clean_env_value($value)
    {
        $value = trim((string) $value);
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }
        return trim($value);
    }
}

if (!function_exists('get_env_var')) {
    /**
     * Cerca una variabile prima nell'ambiente di sistema (getenv / $_SERVER /
     * $_ENV) e, se non la trova, nel file .env. Valore sempre ripulito.
     */
    function get_env_var($key, $fallback_array)
    {
        $sys = getenv($key);
        if ($sys !== false && $sys !== '') {
            log_debug("Variabile dal SISTEMA (getenv): $key");
            return clean_env_value($sys);
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            log_debug("Variabile dal SISTEMA (\$_SERVER): $key");
            return clean_env_value($_SERVER[$key]);
        }
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            log_debug("Variabile dal SISTEMA (\$_ENV): $key");
            return clean_env_value($_ENV[$key]);
        }
        if (isset($fallback_array[$key]) && $fallback_array[$key] !== '') {
            log_debug("Variabile dal file .ENV: $key");
            return clean_env_value($fallback_array[$key]);
        }
        log_debug("ATTENZIONE: variabile NON trovata: $key");
        return '';
    }
}

if (!function_exists('dbc2_api_config')) {
    /**
     * Istanza DBC2 a cui punta il sito: restituisce [apiBase, token, istanza].
     *
     * Le istanze sono due (l'elenco non è fisso):
     *   - DBC2 (default): nessuna DBC2_ISTANZA -> DBC2_API_BASE / DBC2_TOKEN;
     *   - VS (o altra):   DBC2_ISTANZA=VS nel .env del sito -> DBC2_API_BASE_VS / DBC2_TOKEN_VS.
     * Le variabili con suffisso si leggono come le altre (sistema, poi .env): il token
     * resta nell'ambiente del server, il .env versionato dice solo QUALE istanza usare.
     *
     * Fail closed: con un'istanza impostata ma non configurata (o con un nome non
     * valido) restituisce base e token VUOTI, MAI quelli di default: un
     * LANDING_PAGE_ID esiste solo dentro la sua istanza, e ripiegare su un'altra
     * mostrerebbe i dati legali di un'altra landing e manderebbe lì i lead.
     * istanza = '' per il default, il nome in maiuscolo altrimenti.
     */
    function dbc2_api_config(array $env_file)
    {
        $istanza = strtoupper(get_env_var('DBC2_ISTANZA', $env_file));
        if ($istanza === '' || $istanza === 'DBC2') {
            return [rtrim(get_env_var('DBC2_API_BASE', $env_file), '/'), get_env_var('DBC2_TOKEN', $env_file), ''];
        }
        if (!preg_match('/^[A-Z0-9_]{1,32}$/', $istanza)) {
            error_log('dbc2: DBC2_ISTANZA non valida: usare solo lettere, cifre e _');
            return ['', '', $istanza];
        }
        $apiBase = rtrim(get_env_var('DBC2_API_BASE_' . $istanza, $env_file), '/');
        $token = get_env_var('DBC2_TOKEN_' . $istanza, $env_file);
        if ($apiBase === '' || $token === '') {
            error_log('dbc2: istanza ' . $istanza . ' non configurata (DBC2_API_BASE_' . $istanza
                . ' / DBC2_TOKEN_' . $istanza . ' mancanti)');
        }
        return [$apiBase, $token, $istanza];
    }
}

if (!function_exists('dbc2_cache_file')) {
    /**
     * Percorso del file cache del sito. Di norma <cartella sito>/.company-cache.json;
     * se la cartella NON è scrivibile dall'utente del web server (tipico dopo un
     * deploy git fatto con un altro utente) ripiega su <tmp>/dbc2-cache/<hash>.json.
     * Senza questo fallback la scrittura falliva in silenzio e OGNI visita
     * richiamava l'API. config.php e lead_proxy.php DEVONO usare questa funzione,
     * così leggono e scrivono lo stesso file.
     */
    function dbc2_cache_file($siteDir)
    {
        $siteDir = rtrim((string) $siteDir, '/\\');
        $primary = $siteDir . '/.company-cache.json';
        if (is_file($primary) ? is_writable($primary) : is_writable($siteDir)) {
            return $primary;
        }
        // Cartella privata per utente: /tmp è condivisa, un altro utente locale
        // potrebbe pre-crearla e piazzarci un JSON falso (le offerte sono HTML
        // emesso senza escaping). La uso solo se è nostra, non è un symlink e
        // nessun altro può leggerla/scriverla; altrimenti resto sul file primario.
        $uid = function_exists('posix_geteuid') ? posix_geteuid() : null;
        if ($uid === null && DIRECTORY_SEPARATOR !== '\\') {
            // Su Linux senza estensione posix non posso verificare il proprietario
            // della cartella condivisa: niente fallback (fail closed).
            error_log('dbc2: estensione posix assente, nessun fallback cache in tmp');
            return $primary;
        }
        $dir = rtrim(sys_get_temp_dir(), '/\\') . '/dbc2-cache' . ($uid !== null ? '-' . $uid : '');
        if (!is_dir($dir)) {
            @mkdir($dir, 0700, true);
        }
        clearstatcache(true, $dir);
        $st = @lstat($dir);
        $safe = $st !== false
            && !is_link($dir)
            && is_dir($dir)
            && ($uid === null || $st['uid'] === $uid)
            && ($uid === null || ($st['mode'] & 0077) === 0);
        if (!$safe) {
            error_log('dbc2: cartella cache di fallback ' . $dir . ' non sicura: la ignoro');
            return $primary;
        }
        $fallback = $dir . '/' . md5(realpath($siteDir) ?: $siteDir) . '.json';
        // Se la copia temporanea non c'è ancora ma esiste quella nella cartella del
        // sito (es. scritta a mano), la uso in lettura: meglio di niente.
        if (!is_file($fallback) && is_file($primary)) {
            return is_writable($dir) ? $fallback : $primary;
        }
        return $fallback;
    }
}

if (!function_exists('dbc2_cache_write')) {
    /**
     * Scrittura ATOMICA della cache (file temporaneo + rename): chi legge in
     * contemporanea non vede mai un JSON a metà. Gli errori finiscono nel log
     * PHP invece di essere nascosti. Restituisce true/false.
     */
    function dbc2_cache_write($file, $data)
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        // Nome temporaneo imprevedibile, creato in esclusiva (tempnam) nella stessa cartella.
        $tmp = @tempnam(dirname($file), '.dbc2');
        if ($tmp === false || realpath(dirname($tmp)) !== realpath(dirname($file))) {
            if ($tmp !== false) {
                @unlink($tmp); // tempnam ha ripiegato su un'altra cartella: non va bene per rename
            }
            $tmp = false;
        }
        if ($json === false || $tmp === false || @file_put_contents($tmp, $json) === false
            || !@chmod($tmp, 0644) || !@rename($tmp, $file)) {
            if ($tmp !== false) {
                @unlink($tmp);
            }
            error_log('dbc2: impossibile scrivere la cache ' . $file
                . ' (cartella scrivibile: ' . (is_writable(dirname($file)) ? 'si' : 'NO') . ')');
            return false;
        }
        return true;
    }
}

if (!function_exists('dbc2_api_get')) {
    /**
     * GET autenticata (Bearer) verso $url; restituisce l'array decodificato dal
     * JSON oppure null in caso di errore. Logica HTTP CONDIVISA fra l'API vecchia
     * (/companies) e quella nuova (/landing-pages).
     */
    function dbc2_api_get($url, $token)
    {
        log_debug("Chiamata API verso: " . $url);

        // Metodo preferito: cURL (presente sulla maggior parte degli hosting)
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $token,
                    'Accept: application/json',
                ],
            ]);
            $body = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if (curl_errno($ch)) {
                log_debug("Errore cURL: " . curl_error($ch));
            }
            curl_close($ch);
            log_debug("Risposta API HTTP Code: " . $code);
            if ($body !== false && $code >= 200 && $code < 300) {
                $data = json_decode($body, true);
                if (is_array($data)) {
                    return $data;
                }
                log_debug("Errore API: il body restituito non è un JSON valido.");
            } else {
                log_debug("Errore API: risposta fallita o non autorizzata. Body: " . substr((string) $body, 0, 200));
            }
            return null;
        }

        // Fallback: file_get_contents con stream context
        log_debug("cURL non disponibile, uso file_get_contents...");
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "Authorization: Bearer {$token}\r\nAccept: application/json\r\n",
                'timeout' => 5,
                'ignore_errors' => true,
            ],
        ]);
        $body = @file_get_contents($url, false, $context);
        if ($body !== false) {
            $data = json_decode($body, true);
            if (is_array($data)) {
                return $data;
            }
        }
        return null;
    }
}

if (!function_exists('dbc2_api_post')) {
    /**
     * POST JSON autenticata (Bearer) verso $url. Restituisce [status, body, retryAfter]:
     * il body NON viene scartato sugli errori (serve inoltrare al browser, ad
     * esempio, i 422 di validazione). status = 0 se la richiesta non è partita
     * o è andata in timeout. retryAfter = header Retry-After ('' se assente).
     * Usata dal proxy del form contatti (_shared/lead_proxy.php).
     */
    function dbc2_api_post($url, $token, $jsonBody)
    {
        $headers = [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
            'Content-Type: application/json',
        ];
        $retryAfter = '';

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $jsonBody,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$retryAfter) {
                    if (stripos($line, 'Retry-After:') === 0) {
                        $retryAfter = trim(substr($line, 12));
                    }
                    return strlen($line);
                },
            ]);
            $body = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if (curl_errno($ch)) {
                error_log('dbc2_api_post cURL: ' . curl_error($ch));
            }
            curl_close($ch);
            return [$body === false ? 0 : $code, $body === false ? '' : (string) $body, $retryAfter];
        }

        // Fallback: file_get_contents con stream context
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $headers) . "\r\n",
                'content' => $jsonBody,
                'timeout' => 15,
                'ignore_errors' => true, // leggo il body anche sui 4xx/5xx
            ],
        ]);
        $body = @file_get_contents($url, false, $context);
        $code = 0;
        $respHeaders = isset($http_response_header) ? $http_response_header : [];
        if (isset($respHeaders[0]) && preg_match('#\s(\d{3})\s?#', $respHeaders[0], $m)) {
            $code = (int) $m[1];
        }
        foreach ($respHeaders as $line) {
            if (stripos($line, 'Retry-After:') === 0) {
                $retryAfter = trim(substr($line, 12));
            }
        }
        return [$code, $body === false ? '' : (string) $body, $retryAfter];
    }
}

if (!function_exists('fetch_company')) {
    /**
     * API VECCHIA (DEPRECATA, ma ANCORA ATTIVA): GET /companies/{COMPANY_ID}.
     * Restituisce l'oggetto azienda "piatto" oppure null.
     */
    function fetch_company($apiBase, $token, $companyId)
    {
        if ($apiBase === '' || $token === '' || $companyId === '') {
            log_debug("Errore API: parametri di configurazione incompleti.");
            return null; // configurazione incompleta
        }
        return dbc2_api_get($apiBase . '/companies/' . rawurlencode($companyId), $token);
    }
}

if (!function_exists('fetch_landing')) {
    /**
     * API NUOVA: GET /landing-pages/{LANDING_PAGE_ID}.
     * Restituisce la risposta annidata { landing_page, operatore_energetico,
     * company } oppure null.
     */
    function fetch_landing($apiBase, $token, $landingId)
    {
        if ($apiBase === '' || $token === '' || $landingId === '') {
            log_debug("Errore API: parametri di configurazione incompleti.");
            return null; // configurazione incompleta
        }
        return dbc2_api_get($apiBase . '/landing-pages/' . rawurlencode($landingId), $token);
    }
}

if (!function_exists('dbc2_build_assoc')) {
    /**
     * Costruisce un array associativo con TUTTE le $fields (default '') sovrascritte
     * dai valori di $source, GIÀ resi sicuri per l'HTML (null -> ''; scalare ->
     * htmlspecialchars; non scalare -> invariato). Chiavi extra di $source incluse.
     */
    function dbc2_build_assoc(array $fields, $source)
    {
        $out = [];
        foreach ($fields as $f) {
            $out[$f] = '';
        }
        if (is_array($source)) {
            foreach ($source as $k => $v) {
                if ($v === null) {
                    $out[$k] = '';
                } elseif (is_scalar($v)) {
                    $out[$k] = htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
                } else {
                    $out[$k] = $v;
                }
            }
        }
        return $out;
    }
}

if (!function_exists('dbc2_campi_noti')) {
    /** Chiavi note del blocco "company" (e delle variabili piatte dell'API vecchia). */
    function dbc2_campi_noti()
    {
        return [
            'id',
            'company_name',
            'nome_commerciale',
            'parent_id',
            'azienda_madre',
            'p_iva',
            'sede_legale',
            'sede_operativa',
            'pec',
            'email_dpo',
            'email_supporto',
            'capitale_sociale',
            'numero_rea',
            'telefono',
            'logo_url',
            'logo2_url',
            'bpg_customer_id',
            'bpg_customer_name',
            'created_at',
            'updated_at',
        ];
    }
}

if (!function_exists('dbc2_landing_fields')) {
    /** Chiavi note del blocco "landing_page" (API nuova). */
    function dbc2_landing_fields()
    {
        return [
            'id',
            'url',
            'titolo',
            'nome_portale',
            'operatore_energetico_id',
            'company_id',
            'p_iva',
            'sede_legale',
            'sede_operativa',
            'pec',
            'privacy_version',
            'mostra_consenso_0',
            'mostra_consenso_1',
            'mostra_consenso_2',
            'logo_url',
            'logo2_url',
            'settore',      // energia, telefonia, fotovoltaico, ... (aggiunta API "campi del form")
            'campi_form',   // lista dei campi ATTIVI del form lead (array, vedi dbc2_campi_form)
            'created_at',
            'updated_at',
        ];
    }
}

if (!function_exists('dbc2_lead_extra_fields')) {
    /**
     * Campi del form lead configurabili per landing ("Campi del form lead
     * configurabili per landing"), OLTRE a quelli storici (nome_cognome,
     * telefono, email, consensi, offerta_id). Sono le sole chiavi che i proxy
     * inoltrano a POST /lead: un campo non attivo sulla landing viene ignorato
     * dall'API, la validazione (obbligatorietà, formato) la fa l'API (422).
     */
    function dbc2_lead_extra_fields()
    {
        return [
            // anagrafica
            'nome',
            'cognome',
            'telefono_fisso',
            'fascia_oraria_contatto',
            'note',
            // privati
            'codice_fiscale',
            'data_nascita',
            'sesso',
            'luogo_nascita',
            // aziende
            'tipo_cliente',
            'ragione_sociale',
            'partita_iva',
            'codice_fiscale_azienda',
            'pec',
            'codice_sdi',
            'referente_ruolo',
            'settore_ateco',
            'numero_dipendenti',
        ];
    }
}

if (!function_exists('dbc2_lead_build_payload')) {
    /**
     * Payload per POST /lead a partire dai valori inviati dal form ($in) e dai dati
     * che fornisce il SERVER ($server: landing_page_url, ip, user_agent).
     * Unica logica condivisa da lead_proxy.php (siti PHP); il plugin WordPress ne
     * replica le regole. Regole:
     *   - testi: spazi ai bordi tolti (come fa l'API); i campi extra vuoti non si inviano;
     *   - nome_cognome: se vuoto ma arrivano nome/cognome, non si invia (l'API compone
     *     il nome completo); se mancano tutti si invia '' e l'API risponde 422 come prima;
     *   - telefono: solo cifre, "+" iniziale ammesso;
     *   - solo chiavi note: niente campi arbitrari verso l'API.
     */
    function dbc2_lead_build_payload(array $in, array $server)
    {
        $str = function ($k) use ($in) {
            return isset($in[$k]) && is_scalar($in[$k]) ? trim((string) $in[$k]) : '';
        };
        $payload = [];

        $nomeCognome = $str('nome_cognome');
        if ($nomeCognome !== '' || ($str('nome') === '' && $str('cognome') === '')) {
            $payload['nome_cognome'] = $nomeCognome;
        }
        // Solo cifre; ammesso il "+" iniziale del prefisso +39.
        $payload['telefono'] = preg_replace('/(?!^\+)[^\d]/', '', $str('telefono'));
        $email = $str('email');
        $payload['email'] = $email !== '' ? $email : null;

        foreach (dbc2_lead_extra_fields() as $k) {
            $v = $str($k);
            if ($v !== '') {
                $payload[$k] = $v;
            }
        }

        $payload['landing_page_url'] = (string) ($server['landing_page_url'] ?? '');
        // Consensi: valori reali scelti dal visitatore (0=ricontatto, 1=privacy, 2=marketing).
        $payload['consenso_0'] = !empty($in['consenso_0']);
        $payload['consenso_1'] = !empty($in['consenso_1']);
        $payload['consenso_2'] = !empty($in['consenso_2']);
        $payload['ip'] = $server['ip'] ?? null;
        $payload['user_agent'] = $server['user_agent'] ?? null;

        if (isset($in['offerta_id']) && is_scalar($in['offerta_id']) && $in['offerta_id'] !== '') {
            $payload['offerta_id'] = (int) $in['offerta_id'];
        }
        return $payload;
    }
}

if (!function_exists('dbc2_campi_form')) {
    /**
     * Normalizza landing_page.campi_form (GREZZO, dalla risposta API) in una lista
     * di campi attivi, nell'ordine dato dall'API:
     *   ['chiave' => string, 'label' => string, 'gruppo' => string,
     *    'obbligatorio' => bool, 'opzioni' => string[]]
     * Valori NON escapati: usare e() in output. Senza configurazione (chiave assente
     * o lista vuota) restituisce i campi storici: nome_cognome e telefono obbligatori,
     * email facoltativa.
     */
    function dbc2_campi_form($landingPage)
    {
        $raw = is_array($landingPage) && isset($landingPage['campi_form']) ? $landingPage['campi_form'] : null;
        $out = [];
        if (is_array($raw)) {
            foreach ($raw as $f) {
                if (!is_array($f) || !isset($f['chiave']) || !is_string($f['chiave']) || $f['chiave'] === '') {
                    continue;
                }
                $opzioni = [];
                if (isset($f['opzioni']) && is_array($f['opzioni'])) {
                    foreach ($f['opzioni'] as $o) {
                        if (is_scalar($o)) {
                            $opzioni[] = (string) $o;
                        }
                    }
                }
                $out[] = [
                    'chiave' => $f['chiave'],
                    'label' => isset($f['label']) && is_scalar($f['label']) ? (string) $f['label'] : $f['chiave'],
                    'gruppo' => isset($f['gruppo']) && is_scalar($f['gruppo']) ? (string) $f['gruppo'] : '',
                    'obbligatorio' => isset($f['obbligatorio'])
                        && (is_bool($f['obbligatorio']) ? $f['obbligatorio'] : filter_var((string) $f['obbligatorio'], FILTER_VALIDATE_BOOLEAN)),
                    'opzioni' => $opzioni,
                ];
            }
        }
        if ($out === []) {
            $out = [
                ['chiave' => 'nome_cognome', 'label' => 'Nome e cognome', 'gruppo' => 'anagrafica', 'obbligatorio' => true, 'opzioni' => []],
                ['chiave' => 'telefono', 'label' => 'Cellulare', 'gruppo' => 'anagrafica', 'obbligatorio' => true, 'opzioni' => []],
                ['chiave' => 'email', 'label' => 'Email', 'gruppo' => 'anagrafica', 'obbligatorio' => false, 'opzioni' => []],
            ];
        }
        return $out;
    }
}

if (!function_exists('dbc2_operatore_fields')) {
    /** Chiavi note del blocco "operatore_energetico" (API nuova). */
    function dbc2_operatore_fields()
    {
        return [
            'id',
            'nome_marketing',
            'nome_legale',
            'indirizzo',
            'sede_operativa',
            'partita_iva',
            'email_supporto',
            'pec',
            'email_dpo',
            'capitale_sociale',
            'telefono',
            'numero_rea',
            'logo_url',
            'logo2_url',
            'created_at',
            'updated_at',
        ];
    }
}

if (!function_exists('dbc2_offerta_fields')) {
    /** Chiavi note di un singolo elemento del blocco "offerte" (API nuova). */
    function dbc2_offerta_fields()
    {
        return [
            'id',
            'operatore_energetico_id',
            'operatore_energetico_nome',
            'nome',
            'tipologia',
            'titolo',
            'sottotitolo',
            'caratteristiche',
            'caratteristiche_evidenza',
            'footer',
        ];
    }
}

if (!function_exists('dbc2_offerta_list_fields')) {
    /** Campi di un'offerta che sono LISTE di frammenti HTML (default []). */
    function dbc2_offerta_list_fields()
    {
        return ['caratteristiche', 'caratteristiche_evidenza'];
    }
}

if (!function_exists('dbc2_format_tipologia')) {
    /**
     * Formatta il campo "tipologia" di un'offerta per la visualizzazione:
     * sostituisce gli underscore con spazi e rende maiuscola l'iniziale di ogni
     * parola. Es: "gas_uso_non_domestico" -> "Gas Uso Non Domestico".
     * Unicode-aware quando l'estensione mbstring è disponibile.
     */
    function dbc2_format_tipologia($value)
    {
        $s = str_replace('_', ' ', (string) $value);
        if (function_exists('mb_convert_case')) {
            return mb_convert_case($s, MB_CASE_TITLE, 'UTF-8');
        }
        return ucwords($s);
    }
}

if (!function_exists('dbc2_build_offerte')) {
    /**
     * Costruisce la LISTA (array a indice numerico) delle offerte dell'API nuova.
     * ATTENZIONE: i campi testuali delle offerte (titolo, sottotitolo, footer,
     * caratteristiche...) sono FRAMMENTI HTML già pronti generati lato server
     * dall'API fidata: si emettono GREZZI con <?= ?> e NON vanno passati in
     * htmlspecialchars (lo escaping li mostrerebbe come testo con i tag visibili).
     * Ogni offerta esce con TUTTE le $fields: default [] per i campi-lista
     * (caratteristiche, caratteristiche_evidenza), '' per gli altri; i null
     * diventano ''. Se $source non è una lista di array, restituisce [].
     */
    function dbc2_build_offerte(array $fields, $source)
    {
        $listFields = dbc2_offerta_list_fields();
        $out = [];
        if (!is_array($source)) {
            return $out;
        }
        foreach ($source as $item) {
            if (!is_array($item)) {
                continue;
            }
            $row = [];
            foreach ($fields as $f) {
                $row[$f] = in_array($f, $listFields, true) ? [] : '';
            }
            // Valori GREZZI (HTML fidato dall'API): null -> '' / [] a seconda del campo.
            foreach ($item as $k => $v) {
                if ($v === null) {
                    $row[$k] = in_array($k, $listFields, true) ? [] : '';
                } else {
                    $row[$k] = $v;
                }
            }
            // "tipologia": normalizzo per la UI (underscore -> spazi, Title Case).
            if (is_string($row['tipologia']) && $row['tipologia'] !== '') {
                $row['tipologia'] = dbc2_format_tipologia($row['tipologia']);
            }
            $out[] = $row;
        }
        return $out;
    }
}
