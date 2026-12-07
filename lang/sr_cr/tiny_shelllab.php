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
 * Language strings for tiny_shelllab, language 'sr_cr'.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['buttontitle'] = 'Убаци ShellLab вежбу';
$string['checks'] = 'Додатне провере (JSON)';
$string['checkshelp'] = 'Листа провера као {"type": "file_exists", "path": "/home/student/result.txt"}; долазе после провера готове вежбе. Дугме Провери се појављује када постоји бар једна.';
$string['cwd'] = 'Почетни директоријум';
$string['errorchecks'] = 'Додатне провере морају бити JSON листа објеката са пољем "type".';
$string['errorfiles'] = 'Почетни фајлови: ред {$a} није заглавље "=== /apsolutna/putanja [mod] [vlasnik]".';
$string['errorhistory'] = 'Git историја мора бити JSON листа корака.';
$string['errorhub'] = 'Подешавања симулираног GitHub-а морају бити JSON објекат.';
$string['errortoolarge'] = 'Вежба је превелика за текст странице.';
$string['files'] = 'Почетни фајлови';
$string['fileshelp'] = 'Сваки фајл почиње редом "=== /putanja [mod] [vlasnik] [nonl]", а испод њега иде садржај; путања која се завршава са / је директоријум.';
$string['githistory'] = 'Git историја (JSON)';
$string['githistoryhelp'] = 'Кораци који се изврше пре него што ученик почне: {"commit": "poruka", "files": {"a.txt": "tekst\n"}}, {"branch": "ime"}, {"switch": "ime"}, {"merge": "ime"}, {"tag": "ime"}.';
$string['githubhub'] = 'Симулирани GitHub (JSON, није обавезно)';
$string['githubhubhelp'] = 'Додаје удаљени репозиторијум origin. Кључеви: protected (имена грана), requireReview, issues (title, body, author, labels), prs (title, head, base, author).';
$string['gitpath'] = 'Директоријум репозиторијума';
$string['gitremote'] = 'Додај удаљени репозиторијум оригин';
$string['group_git'] = 'Git вежбе';
$string['group_linux'] = 'Linux вежбе';
$string['hostname'] = 'Име рачунара';
$string['menuitem'] = 'ShellLab вежба';
$string['modaledittitle'] = 'Измена ShellLab вежбе';
$string['modaltitle'] = 'Убацивање ShellLab вежбе';
$string['mode'] = 'Режим';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'ShellLab вежба (приказује се када је филтер ShellLab укључен)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Готова вежба';
$string['presetnone'] = 'Ниједна: сопствена вежба';
$string['presetnote'] = 'Вежба доноси свој текст задатка, фајлове и провере; оно што додате испод долази после њих.';
$string['privacy:metadata'] = 'TinyMCE додатак ShellLab не чува личне податке.';
$string['shelllab:viewplugin'] = 'Коришћење дугмета ShellLab у TinyMCE едитору';
$string['showcheatsheet'] = 'Подсетник';
$string['showfiletree'] = 'Стабло фајлова';
$string['showgitgraph'] = 'Git граф';
$string['user'] = 'Корисник';
