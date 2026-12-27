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

/* eslint-disable no-nested-ternary */

/**
 * The dialog for inserting and editing a ShellLab exercise in TinyMCE.
 *
 * @module     tiny_shelllab/ui-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import ModalSaveCancel from 'core/modal_save_cancel';
import ModalEvents from 'core/modal_events';
import Templates from 'core/templates';
import {getStrings} from 'core/str';
import {PRESETS, PRESET_IDS} from 'filter_shelllab/presets-lazy';
import {component} from './common';
import {buildEmbedHtml, parseEmbedConfig} from './embed';
import {buildScenario, valuesFromScenario} from './scenario-lazy';

const FILTER = 'filter_shelllab';
let modalSeq = 0;

/**
 * The embed at the selection of the editor.
 *
 * @param {Object} editor TinyMCE editor
 * @returns {HTMLElement|null}
 */
export const findSelectedEmbed = (editor) => {
    const node = editor.selection?.getNode();
    if (!node || typeof node.closest !== 'function') {
        return null;
    }
    return node.closest('.shelllab-embed, [data-shelllab]');
};

/**
 * The preset options of the dialog, in the order of a course, in a group for Linux and one for Git.
 *
 * @param {Object<string, string>} titles preset id to title
 * @param {string} selected the id selected
 * @param {Object<string, string>} groups the labels of the groups
 * @returns {Array<{label: string, items: Array<Object>}>}
 */
const presetGroups = (titles, selected, groups) => ['linux', 'git'].map((mode) => ({
    label: groups[mode],
    items: PRESET_IDS.filter((id) => (PRESETS[id].mode === 'git' ? 'git' : 'linux') === mode)
        .map((id) => ({id, label: titles[id] || id, selected: id === selected})),
})).filter((g) => g.items.length > 0);

/**
 * Open the dialog for a new exercise or for the one given.
 *
 * @param {Object} editor TinyMCE editor
 * @param {HTMLElement|null} [targetEl] an existing embed to edit
 */
export const openModal = async(editor, targetEl = null) => {
    const existing = targetEl || findSelectedEmbed(editor);
    const cfg = existing ? parseEmbedConfig(existing.getAttribute('data-config')) : null;
    const values = valuesFromScenario(cfg);
    const keys = [
        {key: existing ? 'modaledittitle' : 'modaltitle', component},
        {key: 'save', component: 'core'},
        {key: 'placeholder', component},
        {key: 'group_linux', component},
        {key: 'group_git', component},
        {key: 'errorfiles', component},
        {key: 'errorhistory', component},
        {key: 'errorhub', component},
        {key: 'errorchecks', component},
        {key: 'errortoolarge', component},
        ...PRESET_IDS.map((id) => ({key: `preset_${id}_title`, component: FILTER})),
    ];
    const strings = await getStrings(keys);
    const [title, saveLabel, placeholder, groupLinux, groupGit, errorFiles, errorHistory, errorHub, errorChecks,
        errorTooLarge, ...presetTitles] = strings;
    const titles = Object.fromEntries(PRESET_IDS.map((id, i) => [id, presetTitles[i]]));
    const {html} = await Templates.renderForPromise('tiny_shelllab/modal', {
        uniqid: `shelllab-modal-${++modalSeq}`,
        presetgroups: presetGroups(titles, values.preset, {linux: groupLinux, git: groupGit}),
        linuxmode: values.mode !== 'git',
        gitmode: values.mode === 'git',
        user: values.user,
        hostname: values.hostname,
        cwd: values.cwd,
        files: values.files,
        gitpath: values.gitPath,
        githistory: values.gitHistory,
        gitremote: values.gitRemote,
        githubhub: values.gitHub,
        showfiletree: values.showFileTree,
        showgitgraph: values.showGitGraph,
        showcheatsheet: values.showCheatSheet,
        checks: values.checks,
    });
    const modal = await ModalSaveCancel.create({title, body: html, large: true, removeOnClose: true});
    modal.setSaveButtonText(saveLabel);
    const root = modal.getBody()[0];
    const field = (name) => root.querySelector(`[data-field="${name}"]`);
    const presetSel = field('preset');
    const modeSel = field('mode');
    const graph = field('showGitGraph');
    const errorEl = root.querySelector('[data-region="error"]');
    const presetMode = () => (PRESETS[presetSel.value] ? (PRESETS[presetSel.value].mode === 'git' ? 'git' : 'linux') : null);
    // The mode follows the preset; the Git fields are shown for Git only.
    const sync = (fromPreset) => {
        const pm = presetMode();
        if (pm) {
            modeSel.value = pm;
        }
        modeSel.disabled = !!pm;
        root.querySelector('[data-region="preset-note"]').hidden = !pm;
        const git = modeSel.value === 'git';
        root.querySelectorAll('[data-section="git-only"]').forEach((el) => {
            el.hidden = !git;
        });
        if (fromPreset) {
            graph.checked = git;
        }
    };
    sync(false);
    presetSel.addEventListener('change', () => sync(true));
    modeSel.addEventListener('change', () => {
        graph.checked = modeSel.value === 'git';
        sync(false);
    });
    modal.getRoot().on(ModalEvents.save, (e) => {
        const pm = presetMode();
        const read = {
            preset: presetSel.value,
            mode: modeSel.value,
            user: field('user').value.trim(),
            hostname: field('hostname').value.trim(),
            cwd: field('cwd').value.trim(),
            files: field('files').value,
            gitPath: field('gitPath').value.trim(),
            gitHistory: field('gitHistory').value,
            gitRemote: field('gitRemote').checked,
            gitHub: field('gitHub').value,
            showFileTree: field('showFileTree').checked,
            showGitGraph: graph.checked,
            showCheatSheet: field('showCheatSheet').checked,
            checks: field('checks').value,
        };
        const result = buildScenario(read, pm ? {mode: pm} : null);
        let message = '';
        let html2 = null;
        if (result.error) {
            message = result.error.startsWith('files:') ? errorFiles.replace('{$a}', result.error.slice(6))
                : (result.error === 'history' ? errorHistory : (result.error === 'hub' ? errorHub : errorChecks));
        } else {
            const built = buildEmbedHtml(result.config, placeholder);
            if (built.ok) {
                html2 = built.html;
            } else {
                message = errorTooLarge;
            }
        }
        if (message) {
            e.preventDefault();
            errorEl.textContent = message;
            errorEl.hidden = false;
            return;
        }
        if (existing) {
            editor.dom.setOuterHTML(existing, html2);
        } else {
            editor.insertContent(html2);
        }
    });
    modal.show();
};
