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
 * Language strings (es) for tiny_shelllab.
 *
 * @package    tiny_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['buttontitle'] = 'Insertar ejercicio ShellLab';
$string['checks'] = 'Comprobaciones adicionales (JSON)';
$string['checkshelp'] = 'Lista de comprobaciones como {"type": "file_exists", "path": "/home/student/result.txt"}; se ejecutan tras las de la plantilla.';
$string['cwd'] = 'Carpeta inicial';
$string['errorchecks'] = 'Las comprobaciones adicionales deben ser una lista JSON de objetos con "type".';
$string['errorfiles'] = 'Archivos iniciales: la línea {$a} no es un encabezado "=== /ruta/absoluta [mode] [owner]".';
$string['errorhistory'] = 'El historial de Git debe ser una lista JSON de pasos.';
$string['errorhub'] = 'La configuración del GitHub simulado debe ser un objeto JSON.';
$string['errortoolarge'] = 'El ejercicio es demasiado grande para el texto de la página.';
$string['files'] = 'Archivos iniciales';
$string['fileshelp'] = 'Cada archivo empieza con "=== /ruta [mode] [owner] [nonl]" seguido de su contenido; una ruta acabada en / es una carpeta.';
$string['githistory'] = 'Historial de Git (JSON)';
$string['githistoryhelp'] = 'Pasos antes de empezar: {"commit": "mensaje", "files": {"a.txt": "texto\\n"}}, {"branch": "nombre"}, {"switch": "nombre"}, {"merge": "nombre"}, {"tag": "nombre"}.';
$string['githubhub'] = 'GitHub simulado (JSON, opcional)';
$string['githubhubhelp'] = 'Añade el remoto origin. Claves: protected, requireReview, issues, prs.';
$string['gitpath'] = 'Carpeta del repositorio';
$string['gitremote'] = 'Añadir remoto origin';
$string['group_git'] = 'Ejercicios de Git';
$string['group_linux'] = 'Ejercicios de Linux';
$string['hostname'] = 'Nombre del equipo';
$string['menuitem'] = 'Ejercicio ShellLab';
$string['modaledittitle'] = 'Editar ejercicio ShellLab';
$string['modaltitle'] = 'Insertar ejercicio ShellLab';
$string['mode'] = 'Modo';
$string['mode_git'] = 'Git';
$string['mode_linux'] = 'Linux';
$string['placeholder'] = 'Ejercicio ShellLab (visible cuando el filtro ShellLab está activado)';
$string['pluginname'] = 'ShellLab';
$string['preset'] = 'Ejercicio listo';
$string['presetnone'] = 'Ninguno: ejercicio propio';
$string['presetnote'] = 'El ejercicio incluye enunciado, archivos y comprobaciones; lo que añadas abajo se aplica después.';
$string['privacy:metadata'] = 'El complemento TinyMCE de ShellLab no almacena ningún dato personal.';
$string['shelllab:viewplugin'] = 'Usar el botón ShellLab en el editor TinyMCE';
$string['showcheatsheet'] = 'Chuleta';
$string['showfiletree'] = 'Árbol de archivos';
$string['showgitgraph'] = 'Gráfico Git';
$string['user'] = 'Usuario';
