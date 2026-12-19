<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Impossibile leggere information_schema per verificare la tabella user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Impossibile leggere information_schema; la tabella user_2fa non è stata creata');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Impossibile leggere la tabella config per verificare la preferenza twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Impossibile leggere la tabella configoption per verificare le opzioni di twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Impossibile leggere la tabella config; la preferenza twofactor_mode non è stata inserita');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'La riga della preferenza twofactor_mode non è stata trovata dopo l\'inserimento');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Impossibile leggere la tabella configoption; le opzioni di twofactor_mode non sono state inserite');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Impossibile leggere la tabella smiles per verificare le emoticon di SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Non è stato possibile verificare le preferenze degli editor');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Le preferenze degli editor non sono state inserite');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Impossibile trovare la preferenza %s per le sue opzioni');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'La categoria di preferenze %d è già usata da un\'altra categoria; le preferenze degli editor richiedono quell\'ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Impossibile ottenere il blocco di migrazione %s; riprova l\'aggiornamento');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Impossibile rilasciare il blocco di migrazione %s');
