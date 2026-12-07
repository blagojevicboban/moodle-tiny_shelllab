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
 * Language strings for tiny_shelllab, language 'sr_lt'.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['buttontitle'] = 'Ubaci ShellLab vežbu';
$string['checks'] = 'Dodatne provere (JSON)';
$string['checkshelp'] = 'Lista provera kao {"type": "file_exists", "path": "/home/student/result.txt"}; dolaze posle provera gotove vežbe. Dugme Proveri se pojavljuje kada postoji bar jedna.';
$string['cwd'] = 'Početni direktorijum';
$string['errorchecks'] = 'Dodatne provere moraju biti JSON lista objekata sa poljem "type".';
$string['errorfiles'] = 'Početni fajlovi: red {$a} nije zaglavlje "=== /apsolutna/putanja [mod] [vlasnik]".';
$string['errorhistory'] = 'Git istorija mora biti JSON lista koraka.';
$string['errorhub'] = 'Podešavanja simuliranog GitHub-a moraju biti JSON objekat.';
$string['errortoolarge'] = 'Vežba je prevelika za tekst stranice.';
$string['files'] = 'Početni fajlovi';
$string['fileshelp'] = 'Svaki fajl počinje redom "=== /putanja [mod] [vlasnik] [nonl]", a ispod njega ide sadržaj; putanja koja se završava sa / je direktorijum.';
$string['githistory'] = 'Git istorija (JSON)';
$string['githistoryhelp'] = 'Koraci koji se izvrše pre nego što učenik počne: {"commit": "poruka", "files": {"a.txt": "tekst\n"}}, {"branch": "ime"}, {"switch": "ime"}, {"merge": "ime"}, {"tag": "ime"}.';
$string['githubhub'] = 'Simulirani GitHub (JSON, nije obavezno)';
$string['githubhubhelp'] = 'Dodaje udaljeni repozitorijum origin. Ključevi: protected (imena grana), requireReview, issues (title, body, author, labels), prs (title, head, base, author).';
$string['gitpath'] = 'Direktorijum repozitorijuma';
$string['gitremote'] = 'Dodaj udaljeni repozitorijum origin';
$string['group_git'] = 'Git vežbe';
$string['group_linux'] = 'Linux vežbe';
$string['hostname'] = 'Ime računara';
$string['menuitem'] = 'ShellLab vežba';
$string['modaledittitle'] = 'Izmena ShellLab vežbe';
$string['modaltitle'] = 'Ubacivanje ShellLab vežbe';
$string['mode'] = 'Režim';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'ShellLab vežba (prikazuje se kada je filter ShellLab uključen)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Gotova vežba';
$string['presetnone'] = 'Nijedna: sopstvena vežba';
$string['presetnote'] = 'Vežba donosi svoj tekst zadatka, fajlove i provere; ono što dodate ispod dolazi posle njih.';
$string['privacy:metadata'] = 'TinyMCE dodatak ShellLab ne čuva lične podatke.';
$string['shelllab:viewplugin'] = 'Korišćenje dugmeta ShellLab u TinyMCE editoru';
$string['showcheatsheet'] = 'Podsetnik';
$string['showfiletree'] = 'Stablo fajlova';
$string['showgitgraph'] = 'Git graf';
$string['user'] = 'Korisnik';
