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
 * Version details.
 *
 * @package   local_supervisor_view
 * @copyright 2022 amenitydev
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
global $CFG, $PAGE, $USER, $OUTPUT, $DB;
require_once('../../config.php');
require_once("./lib/functions.php");
include("./lib/test_supervisor_view.php");
require_once("$CFG->dirroot/user/profile/lib.php");
$PAGE->set_url(new moodle_url('/local/supervisor_view/index.php'));
$PAGE->set_context(\context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('title', 'local_supervisor_view'));
$PAGE->set_heading(get_string('heading', 'local_supervisor_view'));

echo $OUTPUT->header();

if (profile_user_record($USER->id)->type !== "superviseur") {
    die("Vous n'êtes pas autorisé à visiter cette page");
}

$students = get_supervisor_students($USER->id);

foreach ($students as $st) {
    echo("<h3>$st->firstname $st->lastname</h3>");
    // Affichage de la timeline de chaque étudiant suivis par le superviseur.
    $stdTimelineWithTasks = array_values(get_timeline_std($st->id));
    if(isUpToDate($stdTimelineWithTasks)) echo("<strong>A jour sur ces délais</strong> <br>");
    else echo("<strong>Pas jour sur ces délais</strong> <br>");
    foreach ($stdTimelineWithTasks as $std_timeline_with_task) {
        foreach ($std_timeline_with_task as $stwt) {
            echo("<li class='list-group-item p-3' style='background-color: $stwt->color'>");
            echo("Semestre : " . $stwt->semester . "<br>");
            echo("Etape : " . $stwt->step_name . "<br>");
            echo("Tâche : " . $stwt->description . "<br>");
            echo("A faire le : " . $stwt->duedate . "<br>");
            echo("Lien : " . $stwt->link . "<br>");
            echo("</li>");
        }
        echo("<hr style='background-color: #0a4b84'>");
    }
}



/**
// Test de la vue superviseur
$task_object = test_supervisor_view();
$object_values = get_object_vars($task_object);

$template_context = (object)[
"task_object" => $task_object
];



echo $OUTPUT->render_from_template('local_supervisor_view/student_overview', $template_context);

 */


echo $OUTPUT->footer();