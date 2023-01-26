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

global $DB, $USER, $CFG;

require_once(__DIR__."../../../config.php");
require_once("$CFG->dirroot/user/profile/lib.php");
require_once('./class/program_form.php');
require_once('./class/select_form.php');
require_once('./class/program.php');

$PAGE->set_url(new moodle_url($CFG->wwwroot.'/study_tracker/addprogram.php'));
$PAGE->set_context(\context_system::instance());

echo $OUTPUT->header();

echo $OUTPUT->render_from_template('local_study_tracker/explication',$USER);

$programform = new program_form();

if ($programform->is_cancelled()) {

} else if ($fromform = $programform->get_data()) {
  $filecontent = file_get_contents("$CFG->dirroot/local/study_tracker/static/programs/$fromform->program");
  $content = simplexml_load_string($filecontent);

  if ($content == false) \core\notification::error("Problème lors de l'instanciation du programme (fichier XML)");
  else{
    $program = program::fromxml($content);
    $startingdate = profile_user_record($USER->id)->admdate;

    if ($program == null) \core\notification::error("Problème lors de l'instanciation du programme (fichier XML)");
    elseif ($startingdate == 0) \core\notification::error("Vous devez d'abord sélectionner une date d'admission");
    else{  
      $program->addusers($USER,$startingdate);
      $program->saveascourse();
      redirect("view.php?usertype=student");
    }
  }
} else {
  $programform->set_data(array());
  $programform->display();
}

echo $OUTPUT->footer();