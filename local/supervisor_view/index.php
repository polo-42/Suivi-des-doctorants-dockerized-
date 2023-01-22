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
$PAGE->set_title(get_string('title', 'local_supervisor_view'));

echo $OUTPUT->header();

/*if (profile_user_record($USER->id)->type !== "superviseur") {
    die("Vous n'êtes pas autorisé à visiter cette page");
}*/

$students = get_supervisor_students($USER->id);

$students_with_timeline = array();
$id_iter = 0;
foreach ($students as $st) {
    $id_iter += 1;
    
    // timeline de chaque étudiant suivis par le superviseur.
    $timeline_std = get_timeline_std($st->id);
    $semestersNotUpToDate = isUpToDate($timeline_std);
    $stdTimelineWithTasks = array_values($timeline_std);
    
    foreach ($stdTimelineWithTasks as $std_timeline_with_task) {
        foreach ($std_timeline_with_task->all_values as $stwt) {
            if($stwt->color=="#f54242"){ //rouge
                $stwt->isCross = true;
            }else if($stwt->color=="#42f560") //vert
            {
                $stwt->isCross = false;
            }
            else{
                $stwt->isCross = true;
            }
        }
    }
    $timelineinfos = array();
    foreach ($stdTimelineWithTasks as $std){
        if (empty($std->all_values)){
            $step = new stdClass();
            $step->isCross = false;
            $step->step_name = "Pas de tâches dans ce semestre";
            array_push($timelineinfos, $step);
        }
        else{
            array_push($timelineinfos, $std->all_values[0]);
        }
    }

    unset($timelineinfos[10]);

    empty($semestersNotUpToDate)? $notUpToDate=false : $notUpToDate=true;
    $student_and_timeline = [
        'id_timeline' => "std" . strval($id_iter),
        'student_infos' => $st,
        'timeline_infos' => $timelineinfos,
        'isUpToDate' => $notUpToDate,
        'semestersNotUpToDate' => $semestersNotUpToDate,
    ];
    array_push($students_with_timeline,$student_and_timeline);

}

$overview_params = [
    'students_with_timeline' => $students_with_timeline,
    'range' => range(1,10),
];

echo $OUTPUT->render_from_template('local_supervisor_view/student_overview', $overview_params);

echo $OUTPUT->footer();