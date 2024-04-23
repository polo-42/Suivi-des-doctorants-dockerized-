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
 * @package   local_study_tracker
 * @copyright 2022 the-creators
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

global $CFG, $DB, $PAGE, $SITE, $OUTPUT, $USER, $SESSION;


require_once('../../config.php');
require_once("$CFG->dirroot/user/profile/lib.php");
require_once("./class/program.php");
require_once("./class/template.php");
require_once("./class/semester.php");

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/study_tracker/view.php'));
$PAGE->set_title($SITE->fullname);

// Compute
$userprofile = profile_user_record($USER->id);
if ($_GET['usertype'] === "student" && $userprofile->type === "doctorant") {
    if(time() < $userprofile->admdate) die(get_string('notyet', 'local_study_tracker'));
    else{
        $program = program::frommdlcourse($USER);

        $pastsemesters = semester::getsemesters(time(),$userprofile->admdate);
        $lastsemester = semester::addsemesters($pastsemesters,10);

        $issemesterview = ($_POST["vue"] =="mensuelle") ? false : true;
        
        $templatedata = new template(["studentview" => template::gettimelinestudent($program, $issemesterview)]);
    }
    
} elseif ($_GET['usertype'] === "supervisor" && $userprofile->type === "superviseur") {
    
    $request = "SELECT id_phd FROM {local_select_supervisor} WHERE id_supervisor=$USER->id";
    $students = $DB->get_records_sql($request);

    $templatedata = new template(["supervisorview" => template::gettimelinelist($students)]);
}
elseif (($_GET['usertype'] === "advisor" && $userprofile->type === "conseiller") || ($_GET['usertype'] === "director" && $userprofile->type === "directeur")){
    
    $templatedata = new template(["dirvisorview" => template::gettimelinelists(["GSEM","SDS"])]);
}
else{
    die(get_string('noaccesspage', 'local_study_tracker'));
}

// Display
echo $OUTPUT->header();
foreach($templatedata->render() as $output){
    echo $output;
}

echo $OUTPUT->footer();