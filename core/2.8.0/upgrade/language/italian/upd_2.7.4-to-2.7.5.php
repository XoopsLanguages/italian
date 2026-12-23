<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s è stato aggiornato in modo che Apache 2.4 ne neghi l\'accesso come fa Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Impossibile scrivere %s. Usa ancora la sintassi di Apache 2.2, a cui Apache 2.4 risponde con un errore del server invece di negare l\'accesso. Sostituiscilo con xoops_data/.htaccess di questa versione.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Impossibile rimuovere la risorsa obsoleta %s. Rimuovila manualmente o correggi i permessi della sua directory e riprova.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Impossibile ispezionare %s. Controlla i permessi di file e directory e riprova.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Archivia i file Bootstrap inutilizzati dei temi');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Pulizia facoltativa per xBootstrap5 e xSwatch5. Scegli questa opzione solo se i tuoi template e le tue pagine personalizzate non caricano più Bootstrap dalle cartelle del tema. I file originali riconosciuti verranno spostati in una cartella di ripristino sotto xoops_data. Fai clic su Continua per lasciarli dove sono.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Cartella di ripristino: %s. Per ripristinare un file archiviato, copialo di nuovo nel percorso del tema corrispondente.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Impossibile archiviare %s in modo sicuro. Verifica che xoops_data e la directory del tema siano scrivibili e supportino i collegamenti fisici sullo stesso file system.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Impossibile completare la pulizia di %s. Controlla la voce conservata in %s prima di ripristinarla manualmente.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Impossibile leggere gli indici di %1$s da information_schema, quindi l\'indice per la rimozione dei token di accesso scaduti non ha potuto essere verificato né aggiunto. Controlla il log degli errori del database e che l\'utente del database abbia i privilegi su quella tabella, quindi riprova; l\'aggiornamento non può concludersi finché non riesce a leggere gli indici, anche se aggiungi tu stesso l\'indice (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Impossibile aggiungere a %1$s l\'indice per la rimozione dei token di accesso scaduti. Aggiungilo tu stesso e riprova: %2$s');
