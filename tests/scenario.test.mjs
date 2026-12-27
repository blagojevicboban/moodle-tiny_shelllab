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
 * Tests of the dialog values and the scenario.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {formatFiles, parseFiles, buildScenario, valuesFromScenario} from '../amd/src/scenario-lazy.js';

const blank = {preset: '', mode: 'linux', user: '', hostname: '', cwd: '', files: '', gitPath: '', gitHistory: '',
    gitRemote: false, gitHub: '', showFileTree: true, showGitGraph: false, showCheatSheet: true, checks: ''};

test('files round-trip through the text, with mode, owner, folders and a missing final newline', () => {
    const files = {
        '/home/student/a.txt': {content: 'one\ntwo\n'},
        '/home/student/run.sh': {content: 'echo hi\n', mode: '0755', owner: 'root'},
        '/home/student/raw': {content: 'JPG'},
        '/home/student/empty': {content: ''},
        '/srv/data': {type: 'dir', mode: '0750'},
    };
    const parsed = parseFiles(formatFiles(files));
    assert.equal(parsed.error, null);
    assert.deepEqual(parsed.files, files);
});

test('a bad header or text before the first header is an error with its line', () => {
    assert.equal(parseFiles('=== relative/path\nx').error, '1');
    assert.equal(parseFiles('hello\n=== /a').error, '1');
    assert.equal(parseFiles('=== /a 0755\nx\n=== /b UPPER').error, '3');
});

test('an empty form is a minimal Linux scenario', () => {
    assert.deepEqual(buildScenario(blank).config, {schema: 'shelllab-v1', mode: 'linux'});
});

test('a preset keeps only what the teacher added', () => {
    const r = buildScenario({...blank, preset: 'git-team', files: '=== /home/student/repo/x.txt\nhi', showGitGraph: true},
        {mode: 'git'});
    assert.deepEqual(r.config, {schema: 'shelllab-v1', preset: 'git-team',
        files: {'/home/student/repo/x.txt': {content: 'hi\n'}}});
});

test('a Git scenario with history and the remote', () => {
    const history = [{commit: 'First', files: {'README.md': '# x\n'}}];
    const r = buildScenario({...blank, mode: 'git', gitPath: '/home/student/p', gitRemote: true, showGitGraph: true,
        gitHistory: JSON.stringify(history)});
    assert.deepEqual(r.config.git, {path: '/home/student/p', history, remote: {name: 'origin', path: '/srv/git/origin.git'}});
    assert.equal(r.config.ui, undefined);
});

test('wrong JSON is reported and nothing is built', () => {
    assert.equal(buildScenario({...blank, mode: 'git', gitHistory: '{'}).error, 'history');
    assert.equal(buildScenario({...blank, checks: '[{"nope":1}]'}).error, 'checks');
    assert.equal(buildScenario({...blank, files: 'x'}).error, 'files:1');
});

test('the values of an existing embed come back to the same scenario', () => {
    const cfg = {schema: 'shelllab-v1', mode: 'git', user: 'ana', hostname: 'box', cwd: '/home/ana/p',
        files: {'/home/ana/p/a': {content: 'x\n'}},
        git: {path: '/home/ana/p', history: [{commit: 'One', files: {a: 'x\n'}}]},
        assertions: [{type: 'git_commit_count', min: 1}], ui: {showFileTree: false}};
    assert.deepEqual(buildScenario(valuesFromScenario(cfg)).config, cfg);
});

test('the simulated GitHub settings add the remote with a hub, and come back into the dialog', () => {
    const hub = {protected: ['main'], issues: [{title: 'Fix the price'}]};
    const r = buildScenario({...blank, mode: 'git', gitPath: '/home/student/p', gitHub: JSON.stringify(hub)});
    assert.deepEqual(r.config.git.remote, {name: 'origin', path: '/srv/git/origin.git', hub});
    assert.deepEqual(JSON.parse(valuesFromScenario(r.config).gitHub), hub);
    assert.equal(buildScenario({...blank, mode: 'git', gitHub: '[1]'}).error, 'hub');
});
