<?php
require __DIR__ . '/_config.php';
$pageTitle = 'Informativa Privacy';

$pageHead = <<<'CSS'
  <style>
    .legal-content {
      padding: 80px 20px;
      max-width: 900px;
      margin: 0 auto;
      line-height: 1.8;
      color: var(--text-label);
    }

    .legal-content h1 {
      color: var(--primary);
      margin-bottom: 40px;
      font-size: 32px;
      text-align: center;
      line-height: 1.3;
    }

    .legal-content h2 {
      color: var(--primary);
      margin-top: 60px;
      margin-bottom: 20px;
      font-size: 20px;
      text-align: center;
      text-transform: uppercase;
      font-weight: 800;
    }

    .legal-content .section-subhead {
      text-align: center;
      font-weight: 800;
      margin-bottom: 30px;
      display: block;
      color: var(--primary);
    }

    .legal-content p {
      margin-bottom: 20px;
      text-align: justify;
    }

    .legal-content ul,
    .legal-content ol {
      margin-bottom: 20px;
      padding-left: 30px;
    }

    .legal-content li {
      margin-bottom: 15px;
      text-align: justify;
    }

    .legal-content .separator {
      text-align: center;
      font-size: 24px;
      margin: 40px 0;
    }

    .legal-content em {
      display: block;
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
CSS;

// Loomen è il titolare del trattamento e il venditore delle offerte della landing.
$titolareNome = $brandName;
$titolareSede = $OPERATORE['indirizzo'];
$titolarePiva = $OPERATORE['partita_iva'];
$titolarePec = $OPERATORE['pec'];
$capitaleSociale = $OPERATORE['capitale_sociale'];
$titolareRea = $OPERATORE['numero_rea'];
$emailDpo = $OPERATORE['email_dpo'];

include __DIR__ . '/header.php';
?>

  <main class="legal-content">
    <h1>INFORMATIVA PRIVACY</h1>
    <em>Informativa ai sensi degli artt. 13 e 14 del Regolamento (UE) 2016/679</em>
    <div class="separator">***</div>

    <p>I dati personali inseriti nel presente form saranno trattati da <strong><?= $titolareNome ?></strong>, in qualità di Titolare del trattamento, per gestire la richiesta di informazioni e ricontatto dell’utente e per fornire consulenza commerciale relativa a offerte luce e gas, anche riferibili a <?= $titolareNome ?>.</p>
    <p>Il trattamento avverrà nel rispetto del Regolamento (UE) 2016/679 (“GDPR”) e della normativa applicabile in materia di protezione dei dati personali, tutela del consumatore, telemarketing, teleselling e Registro Pubblico delle Opposizioni.</p>
    <p>I dati richiesti sono necessari per poter gestire la richiesta di ricontatto. Il mancato conferimento dei dati obbligatori non consentirà l’invio della richiesta.</p>
    <p>La richiesta di ricontatto entro 7 giorni è rivolta a <?= $titolareNome ?> per ricevere assistenza e informazioni sul servizio offerto, nei limiti della richiesta formulata dall’utente.</p>
    <p>Se l’utente chiede di procedere con un’offerta, <?= $titolareNome ?> può trattare i dati necessari per valutare la richiesta e predisporre la proposta commerciale.</p>
    <p>Il consenso all’invio di ulteriori comunicazioni commerciali su prodotti e servizi di <?= $titolareNome ?> tramite telefono, e-mail, SMS o WhatsApp è facoltativo, separato e revocabile in qualsiasi momento.</p>
    <p>L’utente potrà esercitare i diritti previsti dagli artt. 15-22 GDPR, nonché revocare il consenso o opporsi a ulteriori contatti commerciali, scrivendo a <?= $titolareNome ?><?php if ($emailDpo !== ''): ?> oppure al DPO/RPD all’indirizzo: <a href="mailto:<?= $emailDpo ?>"><?= $emailDpo ?></a><?php endif; ?>.</p>

    <h2>1. Titolare del trattamento</h2>
    <p>Il Titolare del trattamento è:</p>
    <p>
      <strong><?= $titolareNome ?></strong><br>
<?php if ($titolareSede !== ''): ?>      Sede legale: <?= $titolareSede ?><br><?php endif; ?>
<?php if ($titolarePiva !== ''): ?>      P.IVA: <?= $titolarePiva ?><br><?php endif; ?>
<?php if ($titolareRea !== ''): ?>      REA: <?= $titolareRea ?><br><?php endif; ?>
<?php if ($capitaleSociale !== ''): ?>      Capitale sociale: <?= $capitaleSociale ?><br><?php endif; ?>
<?php if ($titolarePec !== ''): ?>      PEC: <a href="mailto:<?= $titolarePec ?>"><?= $titolarePec ?></a><?php endif; ?>
    </p>

    <h2>2. Responsabile della Protezione dei Dati / DPO</h2>
<?php if ($emailDpo !== ''): ?>
    <p><?= $titolareNome ?> ha nominato un Responsabile della Protezione dei Dati / Data Protection Officer.</p>
    <p>
      DPO / RPD<br>
      E-mail: <a href="mailto:<?= $emailDpo ?>"><?= $emailDpo ?></a>
    </p>
    <p>Il DPO può essere contattato per questioni relative al trattamento dei dati personali e per l’esercizio dei diritti degli interessati.</p>
<?php else: ?>
    <p>Per le richieste sul trattamento dei dati raccolti tramite il form, si possono usare i recapiti del Titolare indicati al punto 1.</p>
<?php endif; ?>

    <h2>3. Dati personali trattati</h2>
    <p>A seconda dell’utilizzo del sito e dei servizi richiesti, potranno essere trattati i seguenti dati personali:</p>
    <ul>
      <li>dati identificativi, come nome e cognome;</li>
      <li>dati di contatto, come numero di telefono, indirizzo e-mail, indirizzo di residenza o domicilio;</li>
      <li>dati relativi alla richiesta formulata dall’utente;</li>
      <li>dati relativi alla fornitura luce e gas, ove comunicati dall’utente, come tipologia di utenza, consumi, POD, PDR, fornitore attuale, condizioni economiche e dati presenti in bolletta;</li>
      <li>dati necessari alla valutazione di un’offerta o alla predisposizione di una proposta commerciale;</li>
      <li>dati relativi ai consensi prestati, inclusi data, ora, fonte, URL, versione dell’informativa e log tecnici;</li>
      <li>dati di navigazione, come indirizzo IP, informazioni sul browser, dispositivo utilizzato, log di accesso e dati tecnici necessari al funzionamento del sito;</li>
      <li>eventuali comunicazioni trasmesse tramite form, e-mail, telefono, SMS, WhatsApp o altri canali di contatto.</li>
    </ul>
    <p>L’utente è invitato a non inviare dati non necessari rispetto alla richiesta formulata.</p>

    <h2>4. Finalità del trattamento e basi giuridiche</h2>
    <p>I dati personali potranno essere trattati per le seguenti finalità.</p>

    <span class="section-subhead">a) Gestione della richiesta dell’utente</span>
    <p>I dati forniti tramite form, telefono, e-mail, WhatsApp o altri canali sono trattati per rispondere alla richiesta dell’utente, fornire informazioni, svolgere una prima consulenza commerciale e ricontattare l’utente in relazione alla richiesta formulata.</p>
    <p><em>Base giuridica:</em> esecuzione di misure precontrattuali richieste dall’interessato e/o consenso dell’interessato, a seconda della specifica richiesta formulata.</p>

    <span class="section-subhead">b) Ricontatto telefonico per offerte luce e gas</span>
    <p>I dati di contatto possono essere utilizzati per ricontattare l’utente in relazione alla richiesta di informazioni o alla manifestazione di interesse relativa a offerte luce e gas.</p>
    <p>Il ricontatto telefonico viene effettuato solo nei casi consentiti dalla normativa vigente, ad esempio a seguito di richiesta dell’utente, manifestazione di interesse o consenso specifico documentabile.</p>
    <p><em>Base giuridica:</em> richiesta dell’interessato e/o consenso specifico dell’interessato.</p>

    <span class="section-subhead">c) Valutazione di offerte luce e gas</span>
    <p>I dati forniti dall’utente, inclusi eventuali dati presenti in bolletta, possono essere utilizzati per valutare offerte luce e gas coerenti con il profilo di consumo o con la richiesta dell’utente.</p>
    <p><em>Base giuridica:</em> esecuzione di misure precontrattuali richieste dall’interessato e/o consenso dell’interessato.</p>

    <span class="section-subhead">d) Predisposizione della proposta contrattuale</span>
    <p>Quando l’utente chiede di procedere con un’offerta, <?= $titolareNome ?> tratta i dati necessari a predisporre la proposta e a gestire la richiesta di sottoscrizione.</p>
    <p><em>Base giuridica:</em> esecuzione di misure precontrattuali richieste dall’interessato.</p>

    <span class="section-subhead">e) Invio di comunicazioni tramite telefono, e-mail, SMS o WhatsApp</span>
    <p>Previo consenso, i dati potranno essere utilizzati per inviare comunicazioni commerciali o informative tramite telefono, e-mail, SMS, WhatsApp o altri strumenti elettronici.</p>
    <p><em>Base giuridica:</em> consenso dell’interessato.</p>
    <p>L’utente può revocare il consenso in qualsiasi momento, senza pregiudicare la liceità del trattamento effettuato prima della revoca.</p>

    <span class="section-subhead">f) Gestione delle opposizioni e delle richieste di non ricontatto</span>
    <p>I dati minimi necessari potranno essere trattati per registrare la volontà dell’utente di non ricevere ulteriori contatti commerciali, per aggiornare eventuali liste interne di esclusione e per evitare ricontatti non desiderati.</p>
    <p><em>Base giuridica:</em> obbligo di legge e legittimo interesse del Titolare alla corretta gestione delle opposizioni.</p>

    <span class="section-subhead">g) Adempimenti normativi e tutela dei diritti</span>
    <p>I dati potranno essere trattati per adempiere a obblighi di legge, rispondere a richieste delle Autorità competenti, svolgere controlli interni, gestire reclami, contestazioni o eventuali esigenze di accertamento, esercizio o difesa di un diritto.</p>
    <p><em>Base giuridica:</em> obbligo di legge e legittimo interesse del Titolare alla tutela dei propri diritti.</p>

    <h2>5. Natura del conferimento dei dati</h2>
    <p>Il conferimento dei dati richiesti tramite form o altri canali di contatto è facoltativo, ma in mancanza dei dati necessari potrebbe non essere possibile gestire la richiesta, fornire la consulenza richiesta o procedere alla valutazione dell’offerta.</p>
    <p>Il consenso per comunicazioni commerciali ulteriori è facoltativo e può essere revocato in qualsiasi momento.</p>

    <h2>6. Modalità di raccolta dei dati</h2>
    <p>I dati possono essere raccolti:</p>
    <ul>
      <li>direttamente dall’utente, tramite compilazione del form presente sul sito;</li>
      <li>tramite contatto telefonico, e-mail, SMS, WhatsApp o altri canali di comunicazione;</li>
      <li>attraverso eventuali documenti trasmessi dall’utente, come bollette o dati relativi alla fornitura;</li>
      <li>tramite strumenti tecnici di navigazione e cookie, secondo quanto indicato nella Cookie Policy;</li>
      <li>tramite registrazione dei consensi, delle richieste di ricontatto e delle opposizioni manifestate dall’utente.</li>
    </ul>

    <h2>7. Modalità del trattamento e misure di sicurezza</h2>
    <p>Il trattamento dei dati avviene con strumenti informatici e telematici, nel rispetto dei principi di liceità, correttezza, trasparenza, minimizzazione, esattezza, limitazione della conservazione, integrità e riservatezza.</p>
    <p><?= $titolareNome ?> adotta misure tecniche e organizzative adeguate a proteggere i dati personali da accessi non autorizzati, perdita, distruzione, diffusione indebita o trattamenti non consentiti.</p>
    <p>I dati sono trattati da personale autorizzato e istruito, nei limiti delle mansioni assegnate.</p>

    <h2>8. Destinatari dei dati</h2>
    <p>I dati personali potranno essere comunicati o resi accessibili, nei limiti necessari, a:</p>
    <ul>
      <li>personale autorizzato di <?= $titolareNome ?>;</li>
      <li>fornitori di servizi informatici, hosting, manutenzione sito, CRM, piattaforme di gestione contatti, servizi telefonici, SMS, e-mail, WhatsApp o altri strumenti di comunicazione;</li>
      <li>consulenti e professionisti che supportano il Titolare in adempimenti legali, fiscali, amministrativi, tecnici o privacy;</li>
      <li>soggetti pubblici, Autorità o organismi di controllo, nei casi previsti dalla legge;</li>
      <li>eventuali altri soggetti nominati Responsabili del trattamento ai sensi dell’art. 28 GDPR.</li>
    </ul>

    <h2>9. Trasferimento dei dati fuori dallo Spazio Economico Europeo</h2>
    <p>I dati personali sono trattati preferibilmente all’interno dell’Unione Europea o dello Spazio Economico Europeo.</p>
    <p>Qualora, per l’utilizzo di specifici fornitori o strumenti digitali, si rendesse necessario trasferire dati personali verso Paesi extra SEE, il trasferimento avverrà solo in presenza delle garanzie previste dal GDPR, quali decisioni di adeguatezza della Commissione Europea, Clausole Contrattuali Standard o altre garanzie idonee.</p>

    <h2>10. Tempi di conservazione</h2>
    <p>I dati personali sono conservati per il tempo strettamente necessario al perseguimento delle finalità per cui sono stati raccolti.</p>
    <p>In particolare:</p>
    <ul>
      <li>dati raccolti tramite form o richiesta di contatto: fino a 6 mesi dall’ultimo contatto utile, salvo prosecuzione della trattativa, richiesta dell’utente o diversa necessità documentata;</li>
      <li>dati relativi a richieste di offerta o valutazioni commerciali non concluse: fino a 6 mesi dall’ultima interazione, salvo obblighi di legge o esigenze di tutela dei diritti;</li>
      <li>dati e documentazione relativi a consensi, richieste di ricontatto, prove della fonte del contatto e log di acquisizione: per il tempo necessario a dimostrare la liceità del contatto e, di norma, non oltre 24 mesi, salvo contestazioni o obblighi ulteriori;</li>
      <li>dati relativi a richieste di opposizione o liste interne di esclusione: per il tempo necessario a garantire il rispetto della volontà dell’interessato e prevenire ulteriori contatti indesiderati;</li>
      <li>dati trattati per obblighi di legge o tutela dei diritti: per i termini previsti dalla normativa applicabile o per il tempo necessario alla gestione di eventuali contestazioni.</li>
    </ul>
    <p>Decorso il periodo di conservazione, i dati saranno cancellati, anonimizzati o resi inutilizzabili, salvo obblighi di conservazione ulteriori previsti dalla legge.</p>

    <h2>11. Cookie e strumenti di tracciamento</h2>
    <p>Il sito usa una voce tecnica nella memoria locale del browser per ricordare la scelta sul banner. Sono esclusi cookie analitici, di profilazione o pubblicitari.</p>
    <p>La <a href="cookie-policy.php">Cookie Policy</a> descrive lo strumento tecnico e come rimuovere la scelta salvata nel browser.</p>

    <h2>12. Diritti dell’interessato</h2>
    <p>L’interessato può esercitare, nei casi previsti dal GDPR, i seguenti diritti:</p>
    <ul>
      <li>diritto di accesso ai dati personali;</li>
      <li>diritto di rettifica;</li>
      <li>diritto di cancellazione;</li>
      <li>diritto di limitazione del trattamento;</li>
      <li>diritto di opposizione;</li>
      <li>diritto alla portabilità dei dati, ove applicabile;</li>
      <li>diritto di revocare il consenso prestato, senza pregiudicare la liceità del trattamento effettuato prima della revoca.</li>
    </ul>
    <p>Le richieste possono essere inviate al Titolare ai recapiti indicati nella presente informativa<?php if ($emailDpo !== ''): ?> oppure al DPO<?php endif; ?>.</p>

    <h2>13. Diritto di opposizione ai contatti commerciali</h2>
    <p>L’utente può opporsi in qualsiasi momento alla ricezione di ulteriori contatti commerciali.</p>
    <p>L’opposizione può essere comunicata durante il contatto telefonico oppure mediante i recapiti indicati nella presente informativa.</p>
    <p>A seguito dell’opposizione, <?= $titolareNome ?> tratterà i dati minimi necessari per registrare la richiesta e prevenire ulteriori ricontatti non desiderati.</p>

    <h2>14. Reclamo all’Autorità di controllo</h2>
    <p>L’interessato che ritenga che il trattamento dei propri dati personali avvenga in violazione della normativa applicabile ha diritto di proporre reclamo al Garante per la Protezione dei Dati Personali, secondo le <a href="https://www.garanteprivacy.it/home/docweb/-/docweb-display/docweb/4535524" target="_blank" rel="noopener">modalità per presentare un reclamo</a>.</p>

    <h2>15. Trattamento dei dati per la fornitura</h2>
    <p>Se l’utente sottoscrive un’offerta, <?= $titolareNome ?> tratta i dati per gestire il contratto, la fornitura e gli adempimenti connessi. Le informazioni sul trattamento dei dati per la fornitura sono rese disponibili nella documentazione del venditore.</p>

    <h2>16. Aggiornamenti della privacy policy</h2>
    <p>La presente privacy policy potrà essere aggiornata in caso di modifiche normative, tecniche, organizzative o commerciali.</p>
    <p><em>Ultimo aggiornamento: 09/07/2026</em></p>
  </main>

<?php include __DIR__ . '/footer.php'; ?>
