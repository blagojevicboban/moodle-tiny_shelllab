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
 * Language strings for tiny_shelllab, language 'en'.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['buttontitle'] = 'Insert a ShellLab exercise';
$string['checks'] = 'Extra checks (JSON)';
$string['checkshelp'] = 'A list of checks such as {"type": "file_exists", "path": "/home/student/result.txt"}; they come after the checks of the preset. The Check button appears when there is at least one.';
$string['cwd'] = 'Starting folder';
$string['errorchecks'] = 'The extra checks must be a JSON list of objects that have a "type".';
$string['errorfiles'] = 'The starting files: line {$a} is not a header "=== /absolute/path [mode] [owner]".';
$string['errorhistory'] = 'The Git history must be a JSON list of steps.';
$string['errorhub'] = 'The simulated GitHub settings must be a JSON object.';
$string['errortoolarge'] = 'The exercise is too large for a text of the page.';
$string['files'] = 'Starting files';
$string['fileshelp'] = 'Each file starts with a line "=== /path [mode] [owner] [nonl]" followed by its content; a path that ends with / is a folder.';
$string['githistory'] = 'Git history (JSON)';
$string['githistoryhelp'] = 'Steps that run before the student starts: {"commit": "message", "files": {"a.txt": "text\n"}}, {"branch": "name"}, {"switch": "name"}, {"merge": "name"}, {"tag": "name"}.';
$string['githubhub'] = 'Simulated GitHub (JSON, optional)';
$string['githubhubhelp'] = 'Adds the remote origin. Keys: protected (branch names), requireReview, issues (title, body, author, labels), prs (title, head, base, author).';
$string['gitpath'] = 'Repository folder';
$string['gitremote'] = 'Add the remote origin';
$string['group_git'] = 'Git exercises';
$string['group_linux'] = 'Linux exercises';
$string['hostname'] = 'Computer name';
$string['menuitem'] = 'ShellLab exercise';
$string['modaledittitle'] = 'Edit the ShellLab exercise';
$string['modaltitle'] = 'Insert a ShellLab exercise';
$string['mode'] = 'Mode';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'ShellLab exercise (shown when the ShellLab filter is on)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Ready exercise';
$string['presetnone'] = 'None: an exercise of my own';
$string['presetnote'] = 'The exercise brings its task text, files and checks; what you add below comes after them.';
$string['privacy:metadata'] = 'The ShellLab TinyMCE plugin does not store any personal data.';
$string['shelllab:viewplugin'] = 'Use the ShellLab button in the TinyMCE editor';
$string['showcheatsheet'] = 'Cheat sheet';
$string['showfiletree'] = 'File tree';
$string['showgitgraph'] = 'Git graph';
$string['user'] = 'User';
