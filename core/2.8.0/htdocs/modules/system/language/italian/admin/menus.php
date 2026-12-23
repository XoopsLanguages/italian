<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Gestione menu');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Torna all\'elenco dei menu');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Vista per categoria');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Suggerimenti:</strong><ul><li>Usa costanti di lingua (ad es. MENUS_HOME) come titoli, così possono essere tradotti.</li><li>Crea un menus.php personalizzato nella cartella della tua lingua per sovrascrivere i valori delle costanti.</li><li>Trascina le voci per riordinarle. L\'annidamento è supportato fino a 3 livelli.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Attivo');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Abilitato');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Disabilitato');
define('_AM_SYSTEM_MENUS_SAVED', 'Salvato correttamente');
define('_AM_SYSTEM_MENUS_DELETED', 'Eliminato correttamente');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Ordine salvato');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Elenca categorie');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Elenca voci');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Aggiungi categoria');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Modifica categoria');
define('_AM_SYSTEM_MENUS_DELCAT', 'Elimina categoria');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Titolo della categoria');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Qui si può usare il nome di una costante di lingua (ad es. MENUS_HOME) in modo che l\'etichetta sia traducibile.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefisso (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Markup facoltativo mostrato prima del titolo della categoria, ad esempio un\'icona Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Suffisso (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Markup facoltativo mostrato dopo il titolo della categoria.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Collegamento della categoria stessa, ad esempio «index.php» o un URL assoluto.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Destinazione del collegamento');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Posizione');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Eliminare davvero la categoria «%s» e tutte le sue voci?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Aggiungi voce');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Modifica voce');
define('_AM_SYSTEM_MENUS_DELITEM', 'Elimina voce');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Titolo della voce');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Qui si può usare il nome di una costante di lingua in modo che l\'etichetta sia traducibile.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefisso (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Markup facoltativo mostrato prima del titolo della voce, ad esempio un\'icona Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Suffisso (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Markup facoltativo mostrato dopo il titolo della voce. Supporta il segnaposto <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Destinazione del collegamento');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Posizione');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Voce padre');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Categoria');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Eliminare davvero la voce «%s» e le sue sottovoci?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Stessa finestra');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nuova finestra');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Gruppi che possono vedere questa categoria');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Gli utenti devono avere accesso alla categoria prima che una qualsiasi delle sue voci diventi visibile.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Gruppi che possono vedere questa voce');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'I permessi della voce vengono controllati dopo il permesso della categoria padre.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Le modifiche al menu sono state salvate, ma non è stato possibile salvare i permessi dei gruppi. Controlla quali gruppi hanno accesso.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Categoria non trovata');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Impossibile eliminare una categoria protetta');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Impossibile attivare: la categoria è inattiva');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Voce non trovata');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Impossibile eliminare una voce protetta');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Selezionata una voce padre non valida');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Impossibile impostare il padre: si creerebbe un riferimento circolare');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Superata la profondità massima di annidamento (3 livelli)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Impossibile attivare: la voce padre è inattiva');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Non ci sono voci di sottomenu in questa categoria.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Abilita questa voce prima di modificarla');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Abilita questa voce prima di eliminarla');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
