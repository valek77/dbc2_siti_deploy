<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Privacy Policy';



// Recapiti dall'API (con fallback ragionevoli se un campo manca).
$emailSupporto = $siteCompany['email_supporto'];
$emailDpo = $siteCompany['email_dpo'] !== '' ? $siteCompany['email_dpo'] : $siteCompany['email_supporto'];
// Recapiti del Titolare mostrati inline nella sezione "Titolare del trattamento".
$contattoTitolare = implode(' / ', array_filter([$emailSupporto, $siteCompany['pec']]));

include __DIR__ . '/header.php';
?>

  <main class="legal-content">
    <h1>Informativa privacy</h1>
    <p class="provisional-note">Indirizzo e partita IVA sono dati di esempio da sostituire prima della pubblicazione.</p>
    <em>Ai sensi dell’art. 13 del Regolamento UE 2016/679</em>

    <p>Gentile Utente,</p>
    <p>La informiamo che, ai sensi dell’art. 16 del TFUE e dell’art. 8 della Carta dei diritti fondamentali dell’Unione Europea, ogni persona ha diritto alla protezione dei dati di carattere personale che la riguardano, a prescindere dalla nazionalità o residenza. I dati devono essere trattati secondo i principi di liceità, correttezza, trasparenza e minimizzazione, per finalità determinate e sulla base di un fondamento giuridico previsto dalla normativa vigente.</p>
    <p>Questa informativa descrive il trattamento dei dati raccolti da Pedaggio Pratico per gestire le richieste di attivazione del telepedaggio per aziende.</p>

    <h2>TITOLARE DEL TRATTAMENTO</h2>
    <span class="section-subhead">Art. 13, par.1, lett. a</span>
    <p>Conformemente a quanto previsto dal Regolamento UE 2016/679, il Titolare del trattamento è individuato nel soggetto giuridico che gestisce il sito web o la piattaforma digitale attraverso la quale vengono raccolti i dati personali (di seguito, il “Titolare”).</p>
    <p>Il Titolare del trattamento è <?php if ($siteCompany['company_name'] !== '') { ?><strong><?= $siteCompany['company_name'] ?></strong><?php } else { ?>il gestore di Pedaggio Pratico<?php } ?><?php if ($siteCompany['sede_legale'] !== '') { ?>, con sede legale in <strong><?= $siteCompany['sede_legale'] ?></strong><?php } ?><?php if ($siteCompany['p_iva'] !== '') { ?>, Codice Fiscale e Partita IVA <strong><?= $siteCompany['p_iva'] ?></strong><?php } ?><?php if ($contattoTitolare) { ?>, contattabile all’indirizzo e-mail/PEC <strong><?= $contattoTitolare ?></strong><?php } ?>.</p>
    <p>Il Titolare tratta i dati per rispondere alle richieste di attivazione dei servizi di telepedaggio.</p>
    <p>I dati personali saranno trattati secondo i principi di liceità, correttezza, trasparenza, sicurezza e riservatezza. Il trattamento potrà avvenire con strumenti manuali e automatizzati, nel rispetto delle disposizioni di cui all’art. 32 del GDPR e delle misure di sicurezza tecniche e organizzative adeguate.</p>

    <h2>DATA PROTECTION OFFICER</h2>
    <span class="section-subhead">Art.13, par.1, lett. b</span>
    <p>Qualora previsto dalla normativa vigente, il Titolare potrà designare un Responsabile della Protezione dei Dati (RPD – DPO). I relativi dati di contatto saranno resi disponibili sul sito web o mediante specifica comunicazione all’interessato.</p>
<?php if ($siteCompany['email_dpo'] !== '') { ?>    <p>I dati di contatto del Responsabile della Protezione dei Dati (DPO), ove nominato, sono i seguenti: <strong><?= $siteCompany['email_dpo'] ?></strong>.</p>
<?php } ?>

    <h2>FINALITÀ SPECIFICHE DEL TRATTAMENTO DEI DATI PERSONALI</h2>
    <span class="section-subhead">Art. 13, par.1, lett. C</span>
    <p>I dati personali forniti dall’Utente possono essere trattati per le seguenti finalità:</p>
    <ul>
      <li><strong>Gestione delle richieste di attivazione:</strong> rispondere alla richiesta del referente aziendale e fornire informazioni sui passaggi necessari per l’attivazione del telepedaggio.</li>
      <li><strong>Gestione dei contatti commerciali e precontrattuali:</strong> consentire il ricontatto telefonico o tramite strumenti elettronici da parte del Titolare o di soggetti partner autorizzati, esclusivamente previa acquisizione di un consenso valido, documentabile e verificabile, nel rispetto della normativa vigente in materia di telemarketing e tutela dei consumatori.</li>
      <li><strong>Adempimento di obblighi di legge:</strong> rispettare gli obblighi applicabili al trattamento dei dati e alla gestione delle richieste.</li>
      <li><strong>Sicurezza dei sistemi e prevenzione abusi:</strong> garantire il corretto funzionamento del sito, la sicurezza dei sistemi informatici, la prevenzione di utilizzi illeciti o fraudolenti e la tutela dei diritti del Titolare in sede giudiziaria.</li>
    </ul>

    <h2>BASE GIURIDICA</h2>
    <span class="section-subhead">Art. 13, par.1, lett. d</span>
    <p>Il trattamento dei dati personali si fonda sulle seguenti basi giuridiche:</p>
    <ul>
      <li>esecuzione di misure precontrattuali adottate su richiesta dell’interessato, ai sensi dell’art. 6, par. 1, lett. b) del GDPR, per la gestione delle richieste di informazioni, preventivi e contatti commerciali;</li>
      <li>adempimento degli obblighi di legge, ai sensi dell’art. 6, par. 1, lett. c) del GDPR;</li>
      <li>legittimo interesse del Titolare, ai sensi dell’art. 6, par. 1, lett. f) del GDPR, per garantire la sicurezza dei sistemi, prevenire frodi e difendere i propri diritti;</li>
      <li>consenso libero, specifico, informato e inequivocabile dell’interessato, ai sensi dell’art. 6, par. 1, lett. a) del GDPR, per il ricontatto richiesto mediante telefono o strumenti automatizzati.</li>
    </ul>
    <p>Il consenso prestato dall’Utente è registrato e conservato dal Titolare quale prova dell’avvenuta manifestazione di volontà, in conformità alla normativa vigente.</p>

    <h2>NATURA E CATEGORIA DEI DATI PERSONALI TRATTATI</h2>
    <p>Il Titolare tratta dati personali comuni degli Utenti, raccolti direttamente presso l’interessato o acquisiti automaticamente durante l’utilizzo del sito o delle landing page e, segnatamente:</p>
    <ul>
      <li><strong>Dati di navigazione:</strong> I sistemi informatici acquisiscono automaticamente alcuni dati tecnici necessari al funzionamento del sito, quali indirizzo IP, data e ora della richiesta e altre informazioni relative alla connessione.</li>
      <li><strong>Dati forniti tramite il modulo:</strong> nome e cognome, numero di cellulare, eventuale indirizzo email e scelte espresse nel modulo.</li>
      <li><strong>Archiviazione locale:</strong> il sito memorizza la presa visione del banner informativo nel browser. Per i dettagli consulta la <a href="cookie-policy.php">Cookie Policy</a>.</li>
    </ul>

    <h2>MANCATA COMUNICAZIONE DEI DATI PERSONALI E CONSEGUENZE DEL RIFIUTO</h2>
    <span class="section-subhead">Art. 13, par.2, lett. E</span>
    <p>Il conferimento dei dati personali per le finalità di richiesta di informazioni, preventivi e contatti commerciali è necessario per consentire l’erogazione dei servizi richiesti dall’Utente.</p>
    <p>Il referente può scegliere se inviare il modulo e chiedere il ricontatto. Senza i dati richiesti e la conferma del ricontatto il Titolare non può dare seguito alla richiesta tramite questo modulo.</p>

    <h2>MODALITÀ DEL TRATTAMENTO e MISURE TECNICHE E ORGANIZZATIVE</h2>
    <p>Il trattamento dei dati personali avviene mediante strumenti elettronici e informatici idonei a garantire la sicurezza, l’integrità e la riservatezza dei dati.</p>
    <p>Il Titolare adotta misure tecniche e organizzative adeguate, tra cui: • sistemi di autenticazione e controllo degli accessi; • registrazione e tracciabilità delle operazioni sui dati; • sistemi di protezione contro accessi non autorizzati; • procedure di gestione delle richieste degli interessati; • sistemi di conservazione delle prove di consenso.</p>

    <h2>DESTINATARI DI DATI PERSONALI</h2>
    <span class="section-subhead">Art. 13, par.1, lett. e</span>
    <p>I dati personali non saranno diffusi.</p>
    <p>I dati personali possono essere comunicati a fornitori di servizi di telepedaggio e a intermediari commerciali coinvolti nella gestione della richiesta, quando necessario a darvi seguito.</p>
    <p>Tali soggetti trattano i dati in qualità di autonomi titolari o responsabili del trattamento, nel rispetto della normativa vigente.</p>
    <p>Il Titolare può inoltre comunicare i dati a fornitori di servizi tecnici e informatici necessari per il funzionamento del sito e la gestione delle comunicazioni.</p>

    <h2>TRASFERIMENTO DEI DATI VERSO PAESI TERZI</h2>
    <p>I dati personali sono trattati prevalentemente all’interno del territorio dell’Unione Europea.</p>
    <p>Qualora si rendesse necessario trasferire dati verso Paesi terzi, il Titolare adotterà le garanzie previste dal GDPR, quali clausole contrattuali standard o decisioni di adeguatezza della Commissione Europea.</p>

    <h2>DURATA DEL TRATTAMENTO - PERIODO DI CONSERVAZIONE DEI DATI</h2>
    <span class="section-subhead">Art. 13, par.2, lett. a</span>
    <p>I dati personali sono conservati per il tempo strettamente necessario al conseguimento delle finalità per le quali sono raccolti e nel rispetto degli obblighi di legge.</p>
    <p>In particolare:</p>
    <ul>
      <li><strong>dati di contatto e richieste di preventivo:</strong> conservati per un periodo massimo di 12 mesi dalla raccolta;</li>
      <li><strong>dati relativi al consenso al ricontatto:</strong> conservati fino alla revoca del consenso e comunque per un periodo non superiore a 24 mesi;</li>
      <li><strong>dati necessari per adempiere ad obblighi normativi o per la gestione di eventuali contenziosi:</strong> conservati per il periodo previsto dalla legge;</li>
    </ul>
    <p>Decorso il termine di conservazione, i dati saranno cancellati o resi anonimi.</p>

    <h2>LUOGO DI CONSERVAZIONE DEI DATI</h2>
    <p>I dati personali sono conservati su server e infrastrutture informatiche situati all’interno dell’Unione Europea.</p>

    <h2>DIRITTI DELL’INTERESSATO</h2>
    <p>L’interessato può esercitare in qualsiasi momento i diritti previsti dagli articoli da 15 a 22 del Regolamento UE 2016/679, tra cui:</p>
    <ul>
      <li>diritto di accesso ai dati personali;</li>
      <li>diritto di rettifica dei dati inesatti;</li>
      <li>diritto alla cancellazione dei dati;</li>
      <li>diritto alla limitazione del trattamento;</li>
      <li>diritto alla portabilità dei dati;</li>
      <li>diritto di opposizione al trattamento;</li>
      <li>diritto di revocare il consenso in qualsiasi momento.</li>
    </ul>
    <p>L’interessato ha inoltre il diritto di opporsi in qualsiasi momento al trattamento dei propri dati per finalità di marketing diretto e al contatto telefonico per finalità commerciali.</p>
    <p>Qualora l’interessato sia iscritto al Registro Pubblico delle Opposizioni, il Titolare si impegna a verificare preventivamente tale iscrizione prima di effettuare comunicazioni telefoniche a fini commerciali.</p>
    <p>Le richieste relative all’esercizio dei diritti possono essere inviate ai seguenti recapiti:</p>
    <ul>
<?php if ($emailSupporto) { ?>      <li><?= $emailSupporto ?></li>
<?php } ?>
<?php if ($emailDpo && $emailDpo !== $emailSupporto) { ?>      <li><?= $emailDpo ?></li>
<?php } ?>
<?php if ($siteCompany['pec'] !== '') { ?>      <li><?= $siteCompany['pec'] ?></li>
<?php } ?>
    </ul>

    <h2>RECLAMO ALL’AUTORITÀ DI CONTROLLO</h2>
    <p>L’interessato ha il diritto di proporre reclamo all’Autorità Garante per la protezione dei dati personali, ai sensi dell’art. 77 del GDPR, qualora ritenga che il trattamento dei dati violi la normativa vigente.</p>

    <h2>REVOCA DEL CONSENSO</h2>
    <span class="section-subhead">Art.13, par.2, lett. d</span>
    <p>L’interessato può revocare in qualsiasi momento il consenso prestato per finalità di ricontatto, senza pregiudicare la liceità del trattamento effettuato prima della revoca.</p>
<?php if ($emailSupporto) { ?>    <p>Per esercitare la revoca è possibile scrivere a <?= $emailSupporto ?><?= ($emailDpo && $emailDpo !== $emailSupporto) ? ' o ' . $emailDpo : '' ?>.</p>
<?php } ?>

    <h2>AGGIORNAMENTI DELLA PRESENTE INFORMATIVA</h2>
    <p>La presente informativa potrà essere aggiornata in caso di modifiche al sito, al trattamento dei dati o alla normativa applicabile.</p>
    <p>Gli aggiornamenti saranno resi disponibili mediante pubblicazione sul sito web o tramite altri canali informativi appropriati.</p>
  </main>

<?php include __DIR__ . '/footer.php'; ?>
