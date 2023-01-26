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

$PAGE->set_url(new moodle_url($CFG->wwwroot.'/study_tracker/addsupervisor.php'));
$PAGE->set_context(\context_system::instance());

echo $OUTPUT->header();

if (profile_user_record($USER->id)->type == "doctorant") {
  echo("Si vous possédez plusieurs superviseurs, veillez remplir à nouveau le formulaire.");
  $select_form = new local_select_supervisor_select_form();
  $select_form->display();
  echo $OUTPUT->render_from_template('local_study_tracker/programlink', null);
  if ($select_form->is_submitted()) {
      // Traitement du formulaire.
      $data = $select_form->get_data();
      $record = new stdClass();
      $record->id_supervisor = intval($data->supervisor);
      $record->id_phd = intval($USER->id);
      try {
          $DB->insert_record("local_select_supervisor", $record);
          \core\notification::success("Vous avez sélectionner un superviseur");
      } catch (dml_write_exception $dml_write_exception) {
          \core\notification::error("Vous avez déjà sélectionner ce superviseur");
          \core\notification::error($dml_write_exception->getMessage());
      }
  }
}
else{
    die('Vous n\'êtes pas autorisé à accéder à cette page');
}

echo $OUTPUT->footer();