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
 * Language strings (de) for tiny_shelllab.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['buttontitle'] = 'ShellLab-Übung einfügen';
$string['checks'] = 'Zusätzliche Prüfungen (JSON)';
$string['checkshelp'] = 'Eine Liste von Prüfungen wie {"type": "file_exists", "path": "/home/student/result.txt"}; sie laufen nach den Prüfungen der Vorlage. Die Schaltfläche Prüfen erscheint, wenn mindestens eine vorhanden ist.';
$string['cwd'] = 'Startverzeichnis';
$string['errorchecks'] = 'Zusätzliche Prüfungen müssen eine JSON-Liste von Objekten mit einem "type"-Feld sein.';
$string['errorfiles'] = 'Startdateien: Zeile {$a} ist keine Kopfzeile "=== /absoluter/pfad [mode] [owner]".';
$string['errorhistory'] = 'Die Git-Historie muss eine JSON-Liste von Schritten sein.';
$string['errorhub'] = 'Die simulierten GitHub-Einstellungen müssen ein JSON-Objekt sein.';
$string['errortoolarge'] = 'Die Übung ist zu groß für einen Seitentext.';
$string['files'] = 'Startdateien';
$string['fileshelp'] = 'Jede Datei beginnt mit "=== /pfad [mode] [owner] [nonl]", gefolgt vom Inhalt; Pfade mit / am Ende sind Ordner.';
$string['githistory'] = 'Git-Historie (JSON)';
$string['githistoryhelp'] = 'Schritte vor dem Start: {"commit": "Nachricht", "files": {"a.txt": "text\\n"}}, {"branch": "Name"}, {"switch": "Name"}, {"merge": "Name"}, {"tag": "Name"}.';
$string['githubhub'] = 'Simuliertes GitHub (JSON, optional)';
$string['githubhubhelp'] = 'Fügt den Remote origin hinzu. Schlüssel: protected (Branchnamen), requireReview, issues (title, body, author, labels), prs (title, head, base, author).';
$string['gitpath'] = 'Repository-Ordner';
$string['gitremote'] = 'Remote origin hinzufügen';
$string['group_git'] = 'Git-Übungen';
$string['group_linux'] = 'Linux-Übungen';
$string['hostname'] = 'Rechnername';
$string['menuitem'] = 'ShellLab-Übung';
$string['modaledittitle'] = 'ShellLab-Übung bearbeiten';
$string['modaltitle'] = 'ShellLab-Übung einfügen';
$string['mode'] = 'Modus';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'ShellLab-Übung (sichtbar, wenn der ShellLab-Filter aktiv ist)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Fertige Übung';
$string['presetnone'] = 'Keine: eigene Übung';
$string['presetnote'] = 'Die Übung enthält Aufgabentext, Dateien und Prüfungen; Ihre Ergänzungen unten werden danach angewendet.';
$string['privacy:metadata'] = 'Das ShellLab-TinyMCE-Plugin speichert keine personenbezogenen Daten.';
$string['shelllab:viewplugin'] = 'ShellLab-Schaltfläche im TinyMCE-Editor verwenden';
$string['showcheatsheet'] = 'Spickzettel';
$string['showfiletree'] = 'Dateibaum';
$string['showgitgraph'] = 'Git-Graph';
$string['user'] = 'Benutzer';
