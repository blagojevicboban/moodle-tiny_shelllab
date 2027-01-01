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
 * Language strings (pl) for tiny_shelllab.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['buttontitle'] = 'Wstaw ćwiczenie ShellLab';
$string['checks'] = 'Dodatkowe testy (JSON)';
$string['checkshelp'] = 'Lista testów, np. {"type": "file_exists", "path": "/home/student/result.txt"}; wykonywane po testach szablonu.';
$string['cwd'] = 'Folder początkowy';
$string['errorchecks'] = 'Dodatkowe testy muszą być listą JSON obiektów zawierających pole "type".';
$string['errorfiles'] = 'Pliki początkowe: wiersz {$a} nie jest nagłówkiem "=== /bezwzględna/ścieżka [mode] [owner]".';
$string['errorhistory'] = 'Historia Git musi być listą kroków w formacie JSON.';
$string['errorhub'] = 'Ustawienia symulowanego GitHuba muszą być obiektem JSON.';
$string['errortoolarge'] = 'Ćwiczenie jest zbyt duże dla treści strony.';
$string['files'] = 'Pliki początkowe';
$string['fileshelp'] = 'Każdy plik zaczyna się od "=== /ścieżka [mode] [owner] [nonl]", po czym następuje treść; ścieżka zakończona / to folder.';
$string['githistory'] = 'Historia Git (JSON)';
$string['githistoryhelp'] = 'Kroki przed startem: {"commit": "komunikat", "files": {"a.txt": "tekst\\n"}}, {"branch": "nazwa"}, {"switch": "nazwa"}, {"merge": "nazwa"}, {"tag": "nazwa"}.';
$string['githubhub'] = 'Symulowany GitHub (JSON, opcjonalnie)';
$string['githubhubhelp'] = 'Dodaje zdalne repozytorium origin. Klucze: protected, requireReview, issues, prs.';
$string['gitpath'] = 'Folder repozytorium';
$string['gitremote'] = 'Dodaj zdalne origin';
$string['group_git'] = 'Ćwiczenia Git';
$string['group_linux'] = 'Ćwiczenia Linux';
$string['hostname'] = 'Nazwa komputera';
$string['menuitem'] = 'Ćwiczenie ShellLab';
$string['modaledittitle'] = 'Edytuj ćwiczenie ShellLab';
$string['modaltitle'] = 'Wstaw ćwiczenie ShellLab';
$string['mode'] = 'Tryb';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'Ćwiczenie ShellLab (widoczne po włączeniu filtra ShellLab)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Gotowe ćwiczenie';
$string['presetnone'] = 'Brak: własne ćwiczenie';
$string['presetnote'] = 'Ćwiczenie zawiera treść zadania, pliki i testy; elementy dodane poniżej są stosowane po nich.';
$string['privacy:metadata'] = 'Wtyczka TinyMCE ShellLab nie przechowuje żadnych danych osobowych.';
$string['shelllab:viewplugin'] = 'Użyj przycisku ShellLab w edytorze TinyMCE';
$string['showcheatsheet'] = 'Ściągawka';
$string['showfiletree'] = 'Drzewo plików';
$string['showgitgraph'] = 'Graf Git';
$string['user'] = 'Użytkownik';
