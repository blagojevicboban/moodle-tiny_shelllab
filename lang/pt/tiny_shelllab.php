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
 * Language strings (pt) for tiny_shelllab.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['buttontitle'] = 'Inserir exercício ShellLab';
$string['checks'] = 'Verificações extra (JSON)';
$string['checkshelp'] = 'Lista de verificações como {"type": "file_exists", "path": "/home/student/result.txt"}, executadas após as da predefinição.';
$string['cwd'] = 'Pasta inicial';
$string['errorchecks'] = 'As verificações extra devem ser uma lista JSON de objetos com "type".';
$string['errorfiles'] = 'Ficheiros iniciais: a linha {$a} não é um cabeçalho "=== /caminho/absoluto [mode] [owner]".';
$string['errorhistory'] = 'O histórico Git deve ser uma lista JSON de passos.';
$string['errorhub'] = 'As definições do GitHub simulado devem ser um objeto JSON.';
$string['errortoolarge'] = 'O exercício é demasiado grande para o texto da página.';
$string['files'] = 'Ficheiros iniciais';
$string['fileshelp'] = 'Cada ficheiro começa por "=== /caminho [mode] [owner] [nonl]" seguido do conteúdo; um caminho terminado em / é uma pasta.';
$string['githistory'] = 'Histórico Git (JSON)';
$string['githistoryhelp'] = 'Passos antes de começar: {"commit": "mensagem", "files": {"a.txt": "texto\\n"}}, {"branch": "nome"}, {"switch": "nome"}, {"merge": "nome"}, {"tag": "nome"}.';
$string['githubhub'] = 'GitHub simulado (JSON, opcional)';
$string['githubhubhelp'] = 'Adiciona o remoto origin. Chaves: protected, requireReview, issues, prs.';
$string['gitpath'] = 'Pasta do repositório';
$string['gitremote'] = 'Adicionar remoto origin';
$string['group_git'] = 'Exercícios Git';
$string['group_linux'] = 'Exercícios Linux';
$string['hostname'] = 'Nome do computador';
$string['menuitem'] = 'Exercício ShellLab';
$string['modaledittitle'] = 'Editar exercício ShellLab';
$string['modaltitle'] = 'Inserir exercício ShellLab';
$string['mode'] = 'Modo';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'Exercício ShellLab (mostrado quando o filtro ShellLab está ativo)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Exercício pronto';
$string['presetnone'] = 'Nenhum: exercício próprio';
$string['presetnote'] = 'O exercício traz o enunciado, ficheiros e verificações; o que adicionar abaixo é aplicado depois.';
$string['privacy:metadata'] = 'O módulo TinyMCE ShellLab não armazena quaisquer dados pessoais.';
$string['shelllab:viewplugin'] = 'Usar o botão ShellLab no editor TinyMCE';
$string['showcheatsheet'] = 'Folha de referência';
$string['showfiletree'] = 'Árvore de ficheiros';
$string['showgitgraph'] = 'Gráfico Git';
$string['user'] = 'Utilizador';
