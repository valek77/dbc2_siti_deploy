<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Privacy Policy';

// Testo derivato dall'informativa di Again/again-srl.it, adattato al telepedaggio.
// Dati del Titolare dall'API (istanza VS, blocco "company"): valori già puliti per
// l'HTML; ogni riga compare solo se il campo è compilato in DBC2.
$nomeSito = 'Viaggia Senza Soste';
$servizio = 'le richieste di informazioni sulle guide e sui servizi di telepedaggio';
$titolare = $COMPANY['company_name'] !== '' ? $COMPANY['company_name'] : 'il gestore di ' . $nomeSito;
$emailPrivacy = $COMPANY['email_supporto'];
$emailDpo = $COMPANY['email_dpo'];

include __DIR__ . '/header.php';
?>

  <main class="legal-content">
    <h1>INFORMATIVA PER IL TRATTAMENTO DEI DATI PERSONALI</h1>
    <em>Ai sensi dell’art. 13 del Regolamento UE 2016/679</em>

    <p>Gentile Utente,</p>
    <p>La informiamo che, ai sensi dell’art. 16 del TFUE e dell’art. 8 della Carta dei diritti fondamentali dell’Unione Europea, ogni persona ha diritto alla protezione dei dati di carattere personale che la riguardano, a prescindere dalla nazionalità o residenza. I dati devono essere trattati secondo i principi di liceità, correttezza, trasparenza e minimizzazione, per finalità determinate e sulla base di un fondamento giuridico previsto dalla normativa vigente.</p>
    <p>La presente informativa riguarda il trattamento dei dati raccolti tramite il sito <?= $nomeSito ?> per gestire <?= $servizio ?>, anche mediante landing page e strumenti digitali di raccolta contatti.</p>

    <h2>TITOLARE DEL TRATTAMENTO</h2>
    <span class="section-subhead">Art. 13, par.1, lett. a</span>
    <p>Conformemente a quanto previsto dal Regolamento UE 2016/679, il Titolare del trattamento è individuato nel soggetto giuridico che gestisce il sito web o la piattaforma digitale attraverso la quale vengono raccolti i dati personali (di seguito, il “Titolare”).</p>
    <p>Il Titolare fornisce agli interessati le informazioni relative al trattamento dei dati personali effettuato nell’ambito dei servizi offerti online, inclusa la raccolta di richieste di informazioni e di attivazione relative ai servizi di telepedaggio.</p>
    <p>I dati personali saranno trattati secondo i principi di liceità, correttezza, trasparenza, sicurezza e riservatezza. Il trattamento potrà avvenire con strumenti manuali e automatizzati, nel rispetto delle disposizioni di cui all’art. 32 del GDPR e delle misure di sicurezza tecniche e organizzative adeguate.</p>
    <p>Per qualsiasi informazione o per l’esercizio dei diritti è possibile contattare il Titolare ai seguenti recapiti:</p>
    <ul>
      <li><strong>DATI DELLA SOCIETÀ - <?= $titolare ?></strong></li>
<?php if ($COMPANY['p_iva'] !== '') { ?>
      <li>Partita IVA: <?= $COMPANY['p_iva'] ?> - Codice Fiscale: <?= $COMPANY['p_iva'] ?></li>
<?php } ?>
<?php if ($COMPANY['company_name'] !== '') { ?>
      <li>Rag. Sociale: <?= $COMPANY['company_name'] ?></li>
<?php } ?>
<?php if ($COMPANY['sede_legale'] !== '') { ?>
      <li>Indirizzo Sede legale: <?= $COMPANY['sede_legale'] ?></li>
<?php } ?>
<?php if ($COMPANY['numero_rea'] !== '') { ?>
      <li>Rea: <?= $COMPANY['numero_rea'] ?></li>
<?php } ?>
<?php if ($emailPrivacy !== '') { ?>
      <li>Email privacy: <a href="mailto:<?= $emailPrivacy ?>"><?= $emailPrivacy ?></a></li>
<?php } ?>
<?php if ($COMPANY['pec'] !== '') { ?>
      <li>PEC: <a href="mailto:<?= $COMPANY['pec'] ?>"><?= $COMPANY['pec'] ?></a></li>
<?php } ?>
    </ul>

    <h2>DATA PROTECTION OFFICER</h2>
    <span class="section-subhead">Art.13, par.1, lett. b</span>
<?php if ($emailDpo !== '') { ?>
    <p>Il Titolare ha nominato un Responsabile della Protezione dei Dati (DPO), contattabile al seguente indirizzo:</p>
    <ul>
      <li><a href="mailto:<?= $emailDpo ?>"><?= $emailDpo ?></a></li>
    </ul>
<?php } else { ?>
    <p>Qualora previsto dalla normativa vigente, il Titolare potrà designare un Responsabile della Protezione dei Dati (RPD – DPO). I relativi dati di contatto saranno resi disponibili sul sito web o mediante specifica comunicazione all’interessato.</p>
<?php } ?>

    <h2>FINALITÀ SPECIFICHE DEL TRATTAMENTO DEI DATI PERSONALI</h2>
    <span class="section-subhead">Art. 13, par.1, lett. C</span>
    <p>I dati personali forniti dall’Utente possono essere trattati per le seguenti finalità:</p>
    <ul>
      <li><strong>Gestione delle richieste di informazioni e di attivazione del telepedaggio:</strong> consentire all’Utente di richiedere informazioni o ricevere proposte relative ai servizi di telepedaggio, nonché di essere ricontattato da operatori qualificati o partner commerciali per la presentazione delle offerte e dei passaggi necessari all’attivazione.</li>
      <li><strong>Gestione dei contatti commerciali e precontrattuali:</strong> consentire il ricontatto telefonico o tramite strumenti elettronici da parte del Titolare o di soggetti partner autorizzati, esclusivamente previa acquisizione di un consenso valido, documentabile e verificabile, nel rispetto della normativa vigente in materia di telemarketing e tutela dei consumatori.</li>
      <li><strong>Adempimento di obblighi normativi:</strong> garantire il rispetto delle disposizioni previste dalla normativa nazionale ed europea applicabile, inclusi gli obblighi di trasparenza, correttezza commerciale e tracciabilità del consenso, anche in relazione alle disposizioni in materia di contrasto alle pratiche commerciali scorrette e al telemarketing aggressivo.</li>
      <li><strong>Sicurezza dei sistemi e prevenzione abusi:</strong> garantire il corretto funzionamento del sito, la sicurezza dei sistemi informatici, la prevenzione di utilizzi illeciti o fraudolenti e la tutela dei diritti del Titolare in sede giudiziaria.</li>
      <li><strong>Attività di marketing diretto:</strong> inviare comunicazioni promozionali e informative relative a servizi e offerte di telepedaggio e mobilità, mediante telefono, e-mail, SMS o altri strumenti di comunicazione elettronica, esclusivamente previo consenso espresso dell’interessato.</li>
    </ul>

    <h2>BASE GIURIDICA</h2>
    <span class="section-subhead">Art. 13, par.1, lett. d</span>
    <p>Il trattamento dei dati personali si fonda sulle seguenti basi giuridiche:</p>
    <ul>
      <li>esecuzione di misure precontrattuali adottate su richiesta dell’interessato, ai sensi dell’art. 6, par. 1, lett. b) del GDPR, per la gestione delle richieste di informazioni, di attivazione e dei contatti commerciali;</li>
      <li>adempimento di obblighi legali, ai sensi dell’art. 6, par. 1, lett. c) del GDPR, con particolare riferimento agli obblighi previsti dalla normativa in materia di tutela dei consumatori e trasparenza delle comunicazioni commerciali;</li>
      <li>legittimo interesse del Titolare, ai sensi dell’art. 6, par. 1, lett. f) del GDPR, per garantire la sicurezza dei sistemi, prevenire frodi e difendere i propri diritti;</li>
      <li>consenso libero, specifico, informato e inequivocabile dell’interessato, ai sensi dell’art. 6, par. 1, lett. a) del GDPR, per le attività di marketing e per il ricontatto commerciale mediante telefono o strumenti automatizzati.</li>
    </ul>
    <p>Il consenso prestato dall’Utente è registrato e conservato dal Titolare quale prova dell’avvenuta manifestazione di volontà, in conformità alla normativa vigente.</p>

    <h2>NATURA E CATEGORIA DEI DATI PERSONALI TRATTATI</h2>
    <p>Il Titolare tratta dati personali comuni degli Utenti, raccolti direttamente presso l’interessato o acquisiti automaticamente durante l’utilizzo del sito o delle landing page e, segnatamente:</p>
    <ul>
      <li><strong>Dati di navigazione:</strong> I sistemi informatici acquisiscono automaticamente alcuni dati tecnici necessari al funzionamento del sito, quali indirizzo IP, data e ora della richiesta e altre informazioni relative alla connessione.</li>
      <li><strong>Dati personali comuni forniti volontariamente dall’Utente:</strong> Il Titolare tratta i dati personali conferiti mediante la compilazione dei moduli online o tramite contatto telefonico. Tali dati possono comprendere: • nome e cognome; • numero di telefono; • indirizzo e-mail; • dati dell’azienda richiesti dal modulo (ad esempio ragione sociale, partita IVA, settore di attività o codice ATECO).</li>
      <li><strong>Dati relativi alle esigenze di mobilità:</strong> L’Utente può fornire informazioni relative ai veicoli utilizzati e alle proprie esigenze di viaggio, utili per la formulazione di proposte personalizzate.</li>
      <li><strong>Cookie tecnici e archiviazione locale:</strong> Il sito utilizza cookie tecnici e strumenti di archiviazione locale strettamente necessari al funzionamento della piattaforma e all’erogazione dei servizi richiesti. Per i dettagli consulta la <a href="cookie-policy.php">Cookie Policy</a>.</li>
    </ul>

    <h2>MANCATA COMUNICAZIONE DEI DATI PERSONALI E CONSEGUENZE DEL RIFIUTO</h2>
    <span class="section-subhead">Art. 13, par.2, lett. E</span>
    <p>Il conferimento dei dati personali per le finalità di richiesta di informazioni, di attivazione e contatti commerciali è necessario per consentire l’erogazione dei servizi richiesti dall’Utente.</p>
    <p>Il conferimento dei dati per finalità di marketing e contatto commerciale è facoltativo e subordinato al rilascio di uno specifico consenso. L’eventuale rifiuto non pregiudica la possibilità di ricevere informazioni di natura non promozionale.</p>

    <h2>MODALITÀ DEL TRATTAMENTO e MISURE TECNICHE E ORGANIZZATIVE</h2>
    <p>Il trattamento dei dati personali avviene mediante strumenti elettronici e informatici idonei a garantire la sicurezza, l’integrità e la riservatezza dei dati.</p>
    <p>Il Titolare adotta misure tecniche e organizzative adeguate, tra cui: • sistemi di autenticazione e controllo degli accessi; • registrazione e tracciabilità delle operazioni sui dati; • sistemi di protezione contro accessi non autorizzati; • procedure di gestione delle richieste degli interessati; • sistemi di conservazione delle prove di consenso.</p>

    <h2>DESTINATARI DI DATI PERSONALI</h2>
    <span class="section-subhead">Art. 13, par.1, lett. e</span>
    <p>I dati personali non saranno diffusi.</p>
    <p>I dati personali possono essere comunicati a soggetti terzi operanti nel settore del telepedaggio e della mobilità, quali fornitori di servizi di telepedaggio, società partner o intermediari commerciali, esclusivamente per la gestione delle richieste e la conclusione di eventuali contratti di servizio.</p>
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
      <li><strong>dati di contatto e richieste di informazioni o di attivazione:</strong> conservati per un periodo massimo di 12 mesi dalla raccolta;</li>
      <li><strong>dati relativi al consenso al marketing e al contatto commerciale:</strong> conservati fino alla revoca del consenso e comunque per un periodo non superiore a 24 mesi;</li>
      <li><strong>dati necessari per adempiere ad obblighi normativi o per la gestione di eventuali contenziosi:</strong> conservati per il periodo previsto dalla legge.</li>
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
<?php if ($emailPrivacy !== '' || $emailDpo !== '' || $COMPANY['pec'] !== '') { ?>
    <p>Le richieste relative all’esercizio dei diritti possono essere inviate ai seguenti recapiti:</p>
    <ul>
<?php if ($emailPrivacy !== '') { ?>
      <li>Email privacy: <a href="mailto:<?= $emailPrivacy ?>"><?= $emailPrivacy ?></a></li>
<?php } ?>
<?php if ($emailDpo !== '') { ?>
      <li>DPO: <a href="mailto:<?= $emailDpo ?>"><?= $emailDpo ?></a></li>
<?php } ?>
<?php if ($COMPANY['pec'] !== '') { ?>
      <li>PEC: <a href="mailto:<?= $COMPANY['pec'] ?>"><?= $COMPANY['pec'] ?></a></li>
<?php } ?>
    </ul>
<?php } ?>

    <h2>RECLAMO ALL’AUTORITÀ DI CONTROLLO</h2>
    <p>L’interessato ha il diritto di proporre reclamo all’Autorità Garante per la protezione dei dati personali, ai sensi dell’art. 77 del GDPR, qualora ritenga che il trattamento dei dati violi la normativa vigente.</p>

    <h2>REVOCA DEL CONSENSO</h2>
    <span class="section-subhead">Art.13, par.2, lett. d</span>
    <p>L’interessato può revocare in qualsiasi momento il consenso prestato per finalità di marketing o contatto commerciale, senza pregiudicare la liceità del trattamento effettuato prima della revoca.</p>
<?php if ($emailPrivacy !== '') { ?>
    <p>Per esercitare la revoca è possibile scrivere a <a href="mailto:<?= $emailPrivacy ?>"><?= $emailPrivacy ?></a>.</p>
<?php } elseif ($emailDpo !== '' || $COMPANY['pec'] !== '') { ?>
    <p>Per esercitare la revoca è possibile scrivere ai recapiti del Titolare indicati sopra.</p>
<?php } ?>

    <h2>AGGIORNAMENTI DELLA PRESENTE INFORMATIVA</h2>
    <p>La presente informativa potrà essere soggetta a modifiche o aggiornamenti, anche in conseguenza di variazioni normative, evoluzioni tecnologiche o aggiornamenti delle policy aziendali e della tutela dei consumatori.</p>
    <p>Gli aggiornamenti saranno resi disponibili mediante pubblicazione sul sito web o tramite altri canali informativi appropriati.</p>
  </main>

<?php include __DIR__ . '/footer.php'; ?>
