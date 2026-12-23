<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'Supporto libreria GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versione libreria GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Disabilitata</span> (Nessuna miniatura disponibile)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Abilitata</span> (Miniature disponibili)');
$define('_CO_MTOOLS_IMAGEINFO', 'Stato del server');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Dimensione massima dei post consentita (direttiva post_max_size in php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Dimensione massima di upload consentita (direttiva upload_max_filesize in php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Limite di memoria (direttiva memory_limit in php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Meta versione dei download:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>DISATTIVATO</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ATTIVO</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Percorso sul server della radice di XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Stato dei caricamenti del server: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informazioni tratte dal file ini di PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Nota. Il percorso di caricamento *DEVE* contenere il percorso completo sul server della cartella di caricamento.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Stampa</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Crea PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Aggiornamento non riuscito: impossibile rinominare il campo \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Aggiornamento non riuscito: impossibile aggiungere i nuovi campi');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Aggiornamento non riuscito: impossibile rinominare la tabella \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Impossibile creare la colonna nel database : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Questo modulo richiede XOOPS %s+ (installata la versione %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Questo modulo richiede PHP versione %s+ (installata la versione %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Impossibile rimuovere i tag dal modulo Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Le cartelle di caricamento sono state eliminate');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Impossibile eliminare la directory %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Impossibile eliminare %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Impossibile caricare il plugin');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Torna all\'amministrazione di ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Panoramica');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Esclusione di responsabilità');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licenza');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Supporto');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Genera dati di prova');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Numero di record');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Lingua');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Seme casuale (facoltativo)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Aggiungi');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Sostituisci');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'nessun generatore di testo per questa lingua');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Opzioni di generazione non valide.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Modulo non valido o scaduto. Riapri il modulo.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'La sostituzione elimina tutte le righe esistenti in queste tabelle.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Queste scritture non possono essere annullate.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Conferma la sostituzione');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Generate %d righe con il seme %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Nessuna riga è stata modificata. Impossibile copiare i file caricati di esempio in %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Controlla queste scritture di file completate confrontandole con il backup precedente all\'importazione e, se necessario, ripristinale: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Set di dati');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'righe');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importa dati di esempio');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Esporta le tabelle in YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Le esportazioni vengono salvate in una cartella pubblica del modulo e devono contenere solo dati di esempio.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Etichetta di esportazione (facoltativa)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Elimina questo set di dati');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Modulo non valido o scaduto. Riapri il modulo.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Si può eliminare solo un\'esportazione locale.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Eliminare %s e i relativi file caricati?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importare %s? Questa operazione elimina TUTTI i dati attuali del modulo. Le modifiche MyISAM non possono essere annullate.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'L\'esempio usa la versione %s del modulo. La versione installata è la %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Questo set non contiene file caricati. I file a cui si fa riferimento potrebbero mancare.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Conferma');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Set di dati rimosso.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Riprova l\'eliminazione di');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importa dati di esempio (eliminerà TUTTI i dati attuali)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Sei sicuro di voler importare i dati di esempio? (Saranno eliminati TUTTI i dati attuali)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Dati di esempio importati correttamente');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Le righe dei dati di esempio sono state importate, ma non è stato possibile copiare queste cartelle (per copiare i file serve un webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Esporta le tabelle in YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabelle esportate in YAML correttamente');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Cancella dati di esempio');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'I dati di esempio sono stati cancellati');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Sei sicuro di voler cancellare i dati di esempio? (Saranno eliminati TUTTI i dati attuali)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Esporta lo schema del DB in YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Esportazione dello schema del DB in YAML riuscita');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ERRORE: esportazione dello schema del DB in YAML non riuscita');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Mostrare il pulsante Esempio?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'In caso affermativo, il pulsante "Aggiungi dati di esempio" sarà visibile all\'amministratore. Alla prima installazione il valore predefinito è Sì.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Nascondi i pulsanti Importa');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Mostra i pulsanti Importa');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Importazione dei dati di esempio non riuscita');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Conferma');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Sfoglia gli elementi in ordine alfabetico</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Altro');
$define('_CO_MTOOLS_' . 'ALL', 'Tutti');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Diritti di accesso');
$define('_CO_MTOOLS_' . 'ACTION', 'Azione');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Diritti attivi');
$define('_CO_MTOOLS_' . 'BADMIN', 'Amministrazione blocchi');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Descrizione');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centro centrale');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centro sinistra');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centro destra');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Sinistra');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Destra');
$define('_CO_MTOOLS_' . 'SIDE', 'Allineamento');
$define('_CO_MTOOLS_' . 'TITLE', 'Titolo');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Visibile');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Visibile in');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Peso');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Permessi');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Amministrazione blocchi');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Amministrazione blocchi/gruppi');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Gestisci');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Aggiungi un nuovo blocco');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Modifica un blocco');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Clona un blocco');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Gruppi amministratori');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Durata della cache');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Amministrazione blocchi');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Aggiornamento riuscito');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Gestione template');
$define('_CO_MTOOLS_' . 'GENERATE', 'Genera');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nome file');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrazione');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'La cartella "%s" esiste');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'La cartella "%s" non esiste. Crea la cartella specificata con CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Mostrare il pulsante degli strumenti di sviluppo?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'In caso affermativo, la scheda "Migrazione" e gli altri strumenti di sviluppo saranno visibili all\'amministratore.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Feedback');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Database migrato allo schema attuale.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Attenzione! Funzione destinata solo agli sviluppatori. Conferma la scrittura del file di schema dal database attuale.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'File di schema attuale scritto');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nuova versione: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Disponibile</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Non disponibile</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Dovrebbe avere il permesso ( %d ), ma ha ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Crea cartella');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Imposta il permesso');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'La directory è stata creata');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Impossibile creare la directory');
$define('_CO_MTOOLS_' . 'PERMSET', 'Il permesso è stato impostato');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Impossibile impostare il permesso');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Il file è stato copiato');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Impossibile copiare il file');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configurazione immagini ESTERNE');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Larghezza di visualizzazione immagine');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Larghezza di visualizzazione dell\'immagine');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Altezza di visualizzazione immagine');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Altezza di visualizzazione dell\'immagine');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configurazione immagini ESTERNE ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Percorso di caricamento immagini');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Percorso per il caricamento delle immagini');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Dimensione del file immagine (in byte)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','La dimensione massima del file immagine (in byte)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Statistiche del modulo');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Categorie:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elementi');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Non in linea');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Pubblicati');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Respinti');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Inviati');

$define('_CO_MTOOLS_ERROR403', 'Non sei autorizzato a visualizzare questa pagina!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Numero di caratteri a cui troncare il campo di testo lungo');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Imposta il numero massimo di caratteri a cui troncare i campi di testo lunghi');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Sei sicuro di voler eliminare questo blocco?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Clona');
$define('_CO_MTOOLS_CLONE_DSC', 'La clonazione di un modulo non è mai stata così semplice! Basta digitare il nome desiderato e premere il pulsante di invio!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Clona %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Scegli un nome per il nuovo modulo');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Non usare caratteri speciali! <br>Non scegliere il dirname di un modulo esistente o il nome di una tabella del database!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ERRORE: nome del modulo non valido, provane un altro!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ERRORE: nome del modulo già usato, provane un altro!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Congratulazioni! %s è stato creato correttamente!<br>Potrebbe essere necessario modificare i file di lingua.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Attenzione, non siamo riusciti a creare il logo del nuovo modulo. Considera di modificare manualmente assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Spiacenti, la creazione del nuovo clone non è riuscita. Forse è necessario impostare temporaneamente i permessi di scrittura (CHMOD 777) sulla cartella \'modules\' e riprovare.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Genera il markup Schema tramite JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Arricchisci il tuo modulo con dati strutturati per aiutare i motori di ricerca a comprendere meglio il contenuto della tua pagina web');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repository non trovato: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Versione rilasciata non trovata: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Impossibile rinominare la cartella di caricamento, rinominala manualmente');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF per XOOPS non è installato in /class/libraries/vendor/tecnickcom/tcpdf/ <br> Leggi /docs/readme.txt o fai clic sulla scheda Guida per sapere come ottenerlo!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'L\'esportazione non è riuscita e non è stato esportato nulla: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'L\'esportazione dello schema del database non è disponibile.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Impossibile salvare i permessi dei blocchi e ripristinare i permessi precedenti. Controlla i permessi dei blocchi.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Impossibile salvare i permessi dei blocchi; sono stati mantenuti i permessi precedenti.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Tabelle confermate: %s. Scritture di file completate: %s. Riprova a copiare le cartelle non riuscite, oppure ripristina i dati e i file elencati dal backup precedente all\'importazione. Rimuovi i file creati di recente.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Il modulo non ha un file di esempio dei permessi; i suoi permessi sono rimasti invariati.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Righe di permessi non valide ignorate: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Le tabelle sono state modificate senza una transazione, perché %s: non sarebbe stato possibile annullare un errore.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Il file di esempio dei permessi contiene autorizzazioni di più moduli, quindi è stato ignorato; i permessi del modulo sono rimasti invariati.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Impossibile leggere per intero le chiavi esterne che fanno riferimento a %s. Controlla se l\'eliminazione delle righe ha avuto effetto su altre tabelle.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Il file di esempio dei permessi non contiene autorizzazioni valide, quindi è stato ignorato; i permessi del modulo sono rimasti invariati.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Alcuni permessi dei blocchi sono stati salvati e altri no; quei blocchi hanno mantenuto i permessi precedenti. Controlla i permessi dei blocchi.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Il blocco è stato eliminato, ma non è stato possibile rimuovere i suoi permessi. Controlla i permessi dei blocchi.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Il file %s a cui si fa riferimento deve essere esportato da un webmaster.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Il nome o l\'estensione del file in %s non sono consentiti. Correggi il riferimento prima di esportare.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'File mancante in %s. Metti lì il file o elimina il record che vi fa riferimento, poi esporta di nuovo.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Il file %s porta fuori dalla cartella di caricamento del modulo. Mettilo all\'interno di quella cartella.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Il file o la cartella di caricamento di %s è un collegamento. Usa un file e una cartella normali.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'La destinazione di esportazione per %s non è sicura. Controlla la directory di esempio e i suoi collegamenti.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Impossibile creare la cartella di esportazione per %s. Controlla i permessi della directory e lo spazio disponibile.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Impossibile leggere o copiare %s. Controlla i permessi del file e lo spazio disponibile.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Il checksum di %s è cambiato durante l\'esportazione. Attendi il termine degli aggiornamenti dei file e riprova.');
