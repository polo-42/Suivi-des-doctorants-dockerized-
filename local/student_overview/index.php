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
 * @package   local_student_overview
 * @copyright 2022 amenitydev
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__."../../../config.php");
require_once("./lib/functions.php");
require_once("$CFG->dirroot/user/profile/lib.php");

$PAGE->set_url(new moodle_url($CFG->wwwroot.'/supervision'));
$PAGE->set_context(\context_system::instance()); // ici on utilise le contexte le plus haut
$PAGE->set_title(get_string('titleos','local_student_overview'));

global $DB, $USER; // USER contains a lot of property for the user

$userinfo = array_values($DB->get_records_sql('SELECT * FROM {user_info_data} WHERE userid='.$USER->id));

/*if($userinfo[0]->data !== "superviseur"){
  die("Vous n'êtes pas autorisé à visiter cette page");
}*/

$students = array_values($DB->get_records_sql('SELECT u.id,uid.data FROM {user} AS u,{user_info_data} AS uid WHERE u.id=uid.userid AND uid.data="'.$userinfo[1]->data.'"'));
$useractivities = array();
foreach ($students as $student) {
  $activities = get_timeline_std($student->id)[0];
  array_push($useractivities,$activities); // moodle will automatically add prefix if you put curly braces
}

$params = [
  'activities' => array_values($useractivities),
];

echo $OUTPUT->header();

echo $OUTPUT->render_from_template('local_student_overview/student_overview', $params);

echo $OUTPUT->footer();
