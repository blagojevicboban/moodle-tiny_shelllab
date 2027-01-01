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
 * Language strings (fr) for tiny_shelllab.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['buttontitle'] = 'Insérer un exercice ShellLab';
$string['checks'] = 'Vérifications supplémentaires (JSON)';
$string['checkshelp'] = 'Liste de vérifications telle que {"type": "file_exists", "path": "/home/student/result.txt"}, exécutées après celles du modèle. Le bouton Vérifier apparaît dès qu’il y en a au moins une.';
$string['cwd'] = 'Dossier de départ';
$string['errorchecks'] = 'Les vérifications supplémentaires doivent être une liste JSON d\'objets contenant "type".';
$string['errorfiles'] = 'Fichiers de départ : la ligne {$a} n\'est pas un en-tête "=== /chemin/absolu [mode] [owner]".';
$string['errorhistory'] = 'L\'historique Git doit être une liste JSON d\'étapes.';
$string['errorhub'] = 'Les paramètres du GitHub simulé doivent être un objet JSON.';
$string['errortoolarge'] = 'L\'exercice est trop volumineux pour le texte de la page.';
$string['files'] = 'Fichiers de départ';
$string['fileshelp'] = 'Chaque fichier commence par "=== /chemin [mode] [owner] [nonl]" suivi de son contenu ; un chemin finissant par / est un dossier.';
$string['githistory'] = 'Historique Git (JSON)';
$string['githistoryhelp'] = 'Étapes exécutées avant le début : {"commit": "message", "files": {"a.txt": "texte\\n"}}, {"branch": "nom"}, {"switch": "nom"}, {"merge": "nom"}, {"tag": "nom"}.';
$string['githubhub'] = 'GitHub simulé (JSON, optionnel)';
$string['githubhubhelp'] = 'Ajoute le dépôt distant origin. Clés : protected (noms de branches), requireReview, issues (title, body, author, labels), prs (title, head, base, author).';
$string['gitpath'] = 'Dossier du dépôt';
$string['gitremote'] = 'Ajouter le dépôt distant origin';
$string['group_git'] = 'Exercices Git';
$string['group_linux'] = 'Exercices Linux';
$string['hostname'] = 'Nom de la machine';
$string['menuitem'] = 'Exercice ShellLab';
$string['modaledittitle'] = 'Modifier l\'exercice ShellLab';
$string['modaltitle'] = 'Insérer un exercice ShellLab';
$string['mode'] = 'Mode';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'Exercice ShellLab (affiché lorsque le filtre ShellLab est activé)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Exercice prêt à l\'emploi';
$string['presetnone'] = 'Aucun : mon propre exercice';
$string['presetnote'] = 'L\'exercice apporte son énoncé, ses fichiers et ses vérifications ; vos ajouts ci-dessous s\'appliquent ensuite.';
$string['privacy:metadata'] = 'Le plugin TinyMCE ShellLab n\'enregistre aucune donnée personnelle.';
$string['shelllab:viewplugin'] = 'Utiliser le bouton ShellLab dans l\'éditeur TinyMCE';
$string['showcheatsheet'] = 'Aide-mémoire';
$string['showfiletree'] = 'Arborescence';
$string['showgitgraph'] = 'Graphe Git';
$string['user'] = 'Utilisateur';
