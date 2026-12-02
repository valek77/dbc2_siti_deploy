<?php
/**
 * Campi del form lead costruiti da $CAMPI_FORM (landing_page.campi_form, vedi
 * _shared/LEGGIMI.md): solo i campi ATTIVI sulla landing, nell'ordine dell'API,
 * con obbligatorietà e valori ammessi presi dalla configurazione DBC2.
 *
 * Prima di includerlo, la pagina può impostare:
 *   $labelsSito  etichette del sito che sostituiscono quelle dell'API
 *                (es. ['email' => 'Email di lavoro']).
 *
 * Contratto con lead-form.js:
 *   - nome_cognome / telefono / email mantengono gli ID storici fNome / fTel / fEmail;
 *   - ogni altro campo ha data-campo="<chiave API>" e va nel JSON con quella chiave;
 *   - data-obbligatorio="1" sui campi obbligatori;
 *   - il box errore di ogni campo ha data-error-for="<id del campo>".
 */

$labelsSito = isset($labelsSito) && is_array($labelsSito) ? $labelsSito : [];

// Valori ammessi di riserva (dalla guida API) se l'API non manda "opzioni".
$opzioniDefault = [
    'fascia_oraria_contatto' => ['mattina', 'pomeriggio', 'sera', 'indifferente'],
    'sesso' => ['M', 'F'],
    'tipo_cliente' => ['privato', 'azienda', 'professionista', 'condominio'],
    'numero_dipendenti' => ['1-9', '10-49', '50-249', '250+'],
];
// Testo mostrato per alcuni valori (il value inviato resta quello dell'API).
$opzioniTesto = [
    'M' => 'Maschio',
    'F' => 'Femmina',
    '1-9' => 'da 1 a 9',
    '10-49' => 'da 10 a 49',
    '50-249' => 'da 50 a 249',
    '250+' => '250 o più',
];
// Attributi HTML per chiave: tipo, autocomplete, limiti di lunghezza, ecc.
$attrCampo = [
    'nome' => ['autocomplete' => 'given-name', 'maxlength' => '100'],
    'cognome' => ['autocomplete' => 'family-name', 'maxlength' => '100'],
    'telefono_fisso' => ['type' => 'tel', 'autocomplete' => 'tel', 'inputmode' => 'tel', 'maxlength' => '25'],
    'note' => ['maxlength' => '2000'],
    'codice_fiscale' => ['maxlength' => '20', 'autocapitalize' => 'characters', 'spellcheck' => 'false'],
    'data_nascita' => ['type' => 'date', 'autocomplete' => 'bday', 'max' => date('Y-m-d', strtotime('-18 years'))],
    'luogo_nascita' => ['maxlength' => '100'],
    'ragione_sociale' => ['autocomplete' => 'organization', 'maxlength' => '255'],
    'partita_iva' => ['inputmode' => 'numeric', 'maxlength' => '15'],
    'codice_fiscale_azienda' => ['maxlength' => '20', 'autocapitalize' => 'characters', 'spellcheck' => 'false'],
    'pec' => ['type' => 'email', 'maxlength' => '255'],
    'codice_sdi' => ['maxlength' => '9', 'autocapitalize' => 'characters', 'spellcheck' => 'false'],
    'referente_ruolo' => ['autocomplete' => 'organization-title', 'maxlength' => '100'],
    'settore_ateco' => ['maxlength' => '255'],
];

$campiForm = $CAMPI_FORM;
// telefono è sempre obbligatorio (guida API): se manca dalla lista, lo aggiungo.
if (!in_array('telefono', array_column($campiForm, 'chiave'), true)) {
    $campiForm[] = ['chiave' => 'telefono', 'label' => 'Cellulare', 'gruppo' => 'anagrafica', 'obbligatorio' => true, 'opzioni' => []];
}

foreach ($campiForm as $campo) {
    $chiave = $campo['chiave'];
    $obbl = $chiave === 'telefono' || $campo['obbligatorio'];
    $label = isset($labelsSito[$chiave]) ? $labelsSito[$chiave] : $campo['label'];
    $req = $obbl ? ' required data-obbligatorio="1"' : '';

    if ($chiave === 'nome_cognome') {
        $id = 'fNome';
        $control = '<input id="fNome" name="nome" autocomplete="name" maxlength="255"' . $req . ' aria-describedby="errore-fNome">';
    } elseif ($chiave === 'telefono') {
        $id = 'fTel';
        $control = '<input id="fTel" name="telefono" type="tel" autocomplete="tel"' . $req . ' aria-describedby="errore-fTel">';
    } elseif ($chiave === 'email') {
        $id = 'fEmail';
        $control = '<input id="fEmail" name="email" type="email" autocomplete="email" maxlength="255"' . $req . ' aria-describedby="errore-fEmail">';
    } else {
        if (!preg_match('/^[a-z0-9_]+$/', $chiave)) {
            continue; // chiave inattesa: non la stampo
        }
        $id = 'f_' . $chiave;
        $common = 'id="' . $id . '" name="' . $chiave . '" data-campo="' . $chiave . '"' . $req
            . ' aria-describedby="errore-' . $id . '"';
        $opzioni = $campo['opzioni'] ?: (isset($opzioniDefault[$chiave]) ? $opzioniDefault[$chiave] : []);
        if ($opzioni) {
            $control = '<select ' . $common . '><option value="">Seleziona…</option>';
            foreach ($opzioni as $o) {
                $testo = isset($opzioniTesto[$o]) ? $opzioniTesto[$o] : ucfirst($o);
                $control .= '<option value="' . e($o) . '">' . e($testo) . '</option>';
            }
            $control .= '</select>';
        } elseif ($chiave === 'note') {
            $control = '<textarea ' . $common . ' rows="4" maxlength="2000"></textarea>';
        } else {
            $attrs = isset($attrCampo[$chiave]) ? $attrCampo[$chiave] : ['maxlength' => '255'];
            $attrs += ['type' => 'text'];
            $html = '';
            foreach ($attrs as $k => $v) {
                $html .= ' ' . $k . '="' . e($v) . '"';
            }
            $control = '<input ' . $common . $html . '>';
        }
    }
?>
        <div class="form-group">
          <label for="<?= $id ?>"><?= e($label) ?><?= $obbl ? ' *' : '' ?></label>
          <?= $control ?>

          <div class="field-error" id="errore-<?= $id ?>" data-error-for="<?= $id ?>"></div>
        </div>
<?php
}
