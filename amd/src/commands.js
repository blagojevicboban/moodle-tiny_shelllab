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
 * Commands of tiny_shelllab: the toolbar button, the menu item and the double click open the dialog of an exercise.
 *
 * @module     tiny_shelllab/commands
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getStrings} from 'core/str';
import Notification from 'core/notification';
import {component, buttonName, menuItemName, icon, iconSvg} from './common';

/**
 * The embed at the selection of the editor.
 *
 * @param {Object} editor TinyMCE editor
 * @returns {HTMLElement|null}
 */
const findSelectedEmbed = (editor) => {
    const node = editor.selection?.getNode();
    if (!node || typeof node.closest !== 'function') {
        return null;
    }
    return node.closest('.shelllab-embed, [data-shelllab]');
};

/**
 * Load the dialog lazily and open it.
 *
 * @param {Object} editor TinyMCE editor
 * @param {HTMLElement|null} [targetEl] existing embed
 * @returns {Promise<void>}
 */
const openDialog = (editor, targetEl = null) =>
    import('tiny_shelllab/ui-lazy').then((mod) => mod.openModal(editor, targetEl));

/**
 * Set up the icon, the toolbar button, the menu item and the double click that edit an exercise.
 *
 * @returns {Promise<Function>}
 */
export const getSetup = async() => {
    const [buttonTitle, menuTitle] = await getStrings([
        {key: 'buttontitle', component},
        {key: 'menuitem', component},
    ]);

    return (editor) => {
        editor.ui.registry.addIcon(icon, iconSvg);
        const open = () => {
            openDialog(editor).catch(Notification.exception);
        };
        editor.ui.registry.addButton(buttonName, {icon, tooltip: buttonTitle, onAction: open});
        editor.ui.registry.addMenuItem(menuItemName, {icon, text: menuTitle, onAction: open});
        editor.on('DblClick', (ev) => {
            const target = ev.target?.closest?.('.shelllab-embed, [data-shelllab]') || findSelectedEmbed(editor);
            if (target) {
                openDialog(editor, target).catch(Notification.exception);
            }
        });
    };
};
