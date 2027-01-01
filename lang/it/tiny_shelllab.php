<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Language strings (it) for tiny_shelllab.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['buttontitle'] = 'Inserisci esercizio ShellLab';
$string['checks'] = 'Controlli aggiuntivi (JSON)';
$string['checkshelp'] = 'Elenco di controlli come {"type": "file_exists", "path": "/home/student/result.txt"}, eseguiti dopo quelli del preset.';
$string['cwd'] = 'Cartella iniziale';
$string['errorchecks'] = 'I controlli aggiuntivi devono essere un elenco JSON di oggetti con "type".';
$string['errorfiles'] = 'File iniziali: la riga {$a} non è un\'intestazione "=== /percorso/assoluto [mode] [owner]".';
$string['errorhistory'] = 'La cronologia Git deve essere un elenco JSON di passaggi.';
$string['errorhub'] = 'Le impostazioni di GitHub simulato devono essere un oggetto JSON.';
$string['errortoolarge'] = 'L\'esercizio è troppo grande per il testo della pagina.';
$string['files'] = 'File iniziali';
$string['fileshelp'] = 'Ogni file inizia con "=== /percorso [mode] [owner] [nonl]" seguito dal contenuto; un percorso che termina con / è una cartella.';
$string['githistory'] = 'Cronologia Git (JSON)';
$string['githistoryhelp'] = 'Passaggi prima dell\'inizio: {"commit": "messaggio", "files": {"a.txt": "testo\\n"}}, {"branch": "nome"}, {"switch": "nome"}, {"merge": "nome"}, {"tag": "nome"}.';
$string['githubhub'] = 'GitHub simulato (JSON, opzionale)';
$string['githubhubhelp'] = 'Aggiunge il remoto origin. Chiavi: protected, requireReview, issues, prs.';
$string['gitpath'] = 'Cartella del repository';
$string['gitremote'] = 'Aggiungi remoto origin';
$string['group_git'] = 'Esercizi Git';
$string['group_linux'] = 'Esercizi Linux';
$string['hostname'] = 'Nome computer';
$string['menuitem'] = 'Esercizio ShellLab';
$string['modaledittitle'] = 'Modifica esercizio ShellLab';
$string['modaltitle'] = 'Inserisci esercizio ShellLab';
$string['mode'] = 'Modalità';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'Esercizio ShellLab (visibile quando il filtro ShellLab è attivo)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Esercizio pronto';
$string['presetnone'] = 'Nessuno: esercizio personalizzato';
$string['presetnote'] = 'L\'esercizio include testo, file e controlli; ciò che aggiungi sotto viene applicato in seguito.';
$string['privacy:metadata'] = 'Il plugin TinyMCE ShellLab non memorizza alcun dato personale.';
$string['shelllab:viewplugin'] = 'Usa il pulsante ShellLab nell\'editor TinyMCE';
$string['showcheatsheet'] = 'Scheda comandi';
$string['showfiletree'] = 'Albero file';
$string['showgitgraph'] = 'Grafo Git';
$string['user'] = 'Utente';
