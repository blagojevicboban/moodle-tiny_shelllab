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

/* eslint-disable complexity, no-nested-ternary */

/**
 * The form of the dialog and the shelllab-v1 scenario: converting one into the other (pure functions, no DOM).
 *
 * @module     tiny_shelllab/scenario-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const NAME = /^[a-z_][a-z0-9_-]{0,31}$/;
const HEADER = /^===\s+(\S+)((?:\s+\S+)*)\s*$/;
export const DEFAULT_REMOTE = '/srv/git/origin.git';

/**
 * The starting files as text: a line "=== /path [mode] [owner] [nonl]" and the content under it; a path that ends with / is
 * an empty folder.
 *
 * @param {Object} files the files of a scenario (path to content or {type, content, mode, owner})
 * @returns {string}
 */
export const formatFiles = (files) => {
    const out = [];
    for (const [path, f] of Object.entries(files && typeof files === 'object' ? files : {})) {
        const entry = typeof f === 'string' ? {content: f} : (f || {});
        if (entry.type === 'dir') {
            const extra = `${entry.mode ? ` ${entry.mode}` : ''}${entry.owner ? ` ${entry.owner}` : ''}`;
            out.push(`=== ${path.replace(/\/*$/, '/')}${extra}`);
            continue;
        }
        const content = typeof entry.content === 'string' ? entry.content : '';
        const nonl = content !== '' && !content.endsWith('\n');
        out.push(`=== ${path}${entry.mode ? ` ${entry.mode}` : ''}${entry.owner ? ` ${entry.owner}` : ''}${nonl ? ' nonl' : ''}`);
        if (content !== '') {
            out.push(nonl ? content : content.slice(0, -1));
        }
    }
    return out.join('\n');
};

/**
 * The files of the text of the dialog.
 *
 * @param {string} text
 * @returns {{files: Object, error: string|null}} error is a line number message key or null
 */
export const parseFiles = (text) => {
    const files = {};
    let current = null;
    let lines = [];
    const close = () => {
        if (current) {
            if (current.dir) {
                files[current.path] = Object.assign({type: 'dir'}, current.extra);
            } else {
                let content = lines.join('\n');
                if (lines.length && !current.nonl) {
                    content += '\n';
                }
                files[current.path] = Object.assign({content}, current.extra);
            }
        }
        lines = [];
    };
    const source = String(text || '').replace(/\r\n?/g, '\n').split('\n');
    for (let i = 0; i < source.length; i++) {
        const m = HEADER.exec(source[i]);
        if (m) {
            close();
            const path = m[1];
            if (!path.startsWith('/')) {
                return {files: {}, error: `${i + 1}`};
            }
            const extra = {};
            let nonl = false;
            for (const word of m[2].split(/\s+/).filter(Boolean)) {
                if (/^[0-7]{3,4}$/.test(word)) {
                    extra.mode = word;
                } else if (word === 'nonl') {
                    nonl = true;
                } else if (NAME.test(word)) {
                    extra.owner = word;
                } else {
                    return {files: {}, error: `${i + 1}`};
                }
            }
            const dir = path.length > 1 && path.endsWith('/');
            current = {path: dir ? path.replace(/\/+$/, '') : path, dir, nonl, extra};
        } else if (current) {
            lines.push(source[i]);
        } else if (source[i].trim() !== '') {
            return {files: {}, error: `${i + 1}`};
        }
    }
    close();
    // A file without a trailing blank line: drop the empty last line the text editor leaves.
    return {files, error: null};
};

/**
 * Read JSON from a field.
 *
 * @param {string} text
 * @param {string} kind 'array' or 'object'
 * @returns {{value: *, error: boolean}}
 */
const readJson = (text, kind) => {
    const raw = String(text || '').trim();
    if (raw === '') {
        return {value: kind === 'array' ? [] : null, error: false};
    }
    try {
        const value = JSON.parse(raw);
        const ok = kind === 'array' ? Array.isArray(value) : value && typeof value === 'object' && !Array.isArray(value);
        return {value: ok ? value : null, error: !ok};
    } catch (e) {
        return {value: null, error: true};
    }
};

/**
 * The scenario of the values of the dialog.
 *
 * @param {Object} v the values: preset, mode, user, hostname, cwd, files (text), gitPath, gitHistory (text), gitRemote,
 *     gitHub (text), showFileTree, showGitGraph, showCheatSheet, checks (text)
 * @param {Object|null} presetInfo {mode} of the chosen preset, or null
 * @returns {{config: Object|null, error: string|null}} error is 'files:<line>', 'history', 'hub', 'checks' or null
 */
export const buildScenario = (v, presetInfo = null) => {
    const config = {schema: 'shelllab-v1'};
    if (v.preset) {
        config.preset = v.preset;
    }
    const mode = presetInfo ? (presetInfo.mode || 'linux') : (v.mode === 'git' ? 'git' : 'linux');
    if (!v.preset) {
        config.mode = mode;
    }
    if (NAME.test(v.user || '') && v.user !== 'student') {
        config.user = v.user;
    }
    if (/^[A-Za-z0-9-]{1,32}$/.test(v.hostname || '') && v.hostname !== 'lab01') {
        config.hostname = v.hostname;
    }
    if (String(v.cwd || '').startsWith('/')) {
        config.cwd = v.cwd.trim();
    }
    const parsed = parseFiles(v.files);
    if (parsed.error) {
        return {config: null, error: `files:${parsed.error}`};
    }
    if (Object.keys(parsed.files).length) {
        config.files = parsed.files;
    }
    const hub = readJson(v.gitHub, 'object');
    if (hub.error) {
        return {config: null, error: 'hub'};
    }
    if (mode === 'git' && (!v.preset || v.gitHistory.trim() !== '' || v.gitRemote || hub.value)) {
        const history = readJson(v.gitHistory, 'array');
        if (history.error) {
            return {config: null, error: 'history'};
        }
        if (!v.preset || history.value.length || v.gitRemote || hub.value) {
            const git = {path: String(v.gitPath || '').startsWith('/') ? v.gitPath.trim() : (config.cwd || '/home/student'),
                history: history.value};
            if (v.gitRemote || hub.value) {
                git.remote = {name: 'origin', path: DEFAULT_REMOTE};
                if (hub.value) {
                    git.remote.hub = hub.value;
                }
            }
            config.git = git;
        }
    }
    const checks = readJson(v.checks, 'array');
    if (checks.error || !checks.value.every((c) => c && typeof c === 'object' && typeof c.type === 'string')) {
        return {config: null, error: 'checks'};
    }
    if (checks.value.length) {
        config.assertions = checks.value;
    }
    const ui = {};
    if (v.showFileTree === false) {
        ui.showFileTree = false;
    }
    if (v.showGitGraph !== (mode === 'git')) {
        ui.showGitGraph = !!v.showGitGraph;
    }
    if (v.showCheatSheet === false) {
        ui.showCheatSheet = false;
    }
    if (Object.keys(ui).length) {
        config.ui = ui;
    }
    return {config, error: null};
};

/**
 * The values of the dialog for a scenario (an existing embed, or nothing for a new one).
 *
 * @param {Object|null} cfg shelllab-v1 scenario
 * @returns {Object}
 */
export const valuesFromScenario = (cfg) => {
    const c = cfg && typeof cfg === 'object' ? cfg : {};
    const ui = c.ui && typeof c.ui === 'object' ? c.ui : {};
    const git = c.git && typeof c.git === 'object' ? c.git : null;
    const mode = c.mode === 'git' ? 'git' : 'linux';
    return {
        preset: typeof c.preset === 'string' ? c.preset : '',
        mode,
        user: typeof c.user === 'string' ? c.user : '',
        hostname: typeof c.hostname === 'string' ? c.hostname : '',
        cwd: typeof c.cwd === 'string' ? c.cwd : '',
        files: formatFiles(c.files),
        gitPath: git && typeof git.path === 'string' ? git.path : '',
        gitHistory: git && Array.isArray(git.history) && git.history.length ? JSON.stringify(git.history, null, 2) : '',
        gitRemote: !!(git && git.remote),
        gitHub: git && git.remote && git.remote.hub ? JSON.stringify(git.remote.hub, null, 2) : '',
        showFileTree: ui.showFileTree !== false,
        showGitGraph: typeof ui.showGitGraph === 'boolean' ? ui.showGitGraph : mode === 'git',
        showCheatSheet: ui.showCheatSheet !== false,
        checks: Array.isArray(c.assertions) && c.assertions.length ? JSON.stringify(c.assertions, null, 2) : '',
    };
};
