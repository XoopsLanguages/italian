<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Preparazione di XOOPS a Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Token di sicurezza non corrispondente — la richiesta è stata ignorata. Esegui di nuovo la scansione e riprova.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nessun template è stato analizzato — la directory o l\'estensione non era valida. Non è stato registrato nulla; correggi e ripeti la scansione.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Preparazione a Smarty 5 — Risultati della scansione');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regola');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Livello');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Corrispondenza');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'File');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Numero di correzioni');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Non scrivibile — correggi i permessi del file per la riparazione automatica.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Compatibile con le versioni future — correggibile automaticamente (valido in Smarty 4 e 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Blocco di Smarty 4 — non verrà compilato. Sposta la logica PHP nel controller del modulo e passa il risultato con assign(), oppure registra un plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Possibile markup letterale (ad es. JS/ASP inline) — da verificare; non corretto automaticamente.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Richiede una revisione manuale prima di Smarty 5 — non corretto automaticamente.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Riepilogo della preparazione a Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'File controllati');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Blocchi di Smarty 4 (da correggere)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Compatibili con le versioni future (correggibili automaticamente)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Revisione manuale (da pianificare per Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Preparazione a Smarty 5 — Riparazioni applicate');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Backup');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opzioni di nuova scansione');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Avvia scansione');
define('_XOOPS_SMARTY5_SCANNER_END', 'Termina scansione / prosegui');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Modalità di scansione');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (prerequisiti 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Preparazione a Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Entrambe (consigliato)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Seleziona «Sì» e avvia la scansione per applicare le correzioni automatiche compatibili con le versioni future (ereditarietà dei blocchi e date_format). I template personalizzati dall\'utente vengono prima salvati in *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Esegui la scansione di preparazione a Smarty 5 prima di procedere con l\'aggiornamento.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'L\'aggiornamento non può iniziare finché i template contengono tag incompatibili con Smarty 4 che non verranno visualizzati.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'I seguenti template contengono tag &lt;{php}&gt; / &lt;{include_php}&gt; rimossi in Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Sposta la logica PHP nel controller del modulo e passa il risultato al template con assign(), oppure registra un plugin Smarty. Poi ripeti la scansione.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Ripeti la scansione');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Capisco che i template elencati sopra contengono tag incompatibili con Smarty 4 che non verranno visualizzati e scelgo comunque di procedere.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Procedi nonostante i blocchi');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nessun blocco trovato — puoi procedere con l\'aggiornamento.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Preparare i template per Smarty 5</h3>

<p>XOOPS 2.7.x funziona con <strong>Smarty 4</strong>. Questa scansione di preparazione mantiene il tuo sito funzionante oggi con Smarty 4 e intanto lo prepara a un futuro motore Smarty 5, senza sorprese in seguito:</p>
<ul>
<li>I <strong>blocchi</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) sono segnalati in rosso — vanno rimossi prima che l'aggiornamento possa iniziare.</li>
<li>Gli elementi <strong>compatibili con le versioni future</strong> (ereditarietà dei blocchi, <code>date_format</code>) vengono corretti automaticamente su richiesta — prima viene fatto un backup, con output identico in Smarty 4.</li>
<li>Gli elementi da <strong>rivedere manualmente</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formati di data locali, modificatori nativi) vengono segnalati perché tu possa pianificarli — mai riscritti in silenzio.</li>
</ul>
EOT,
);
