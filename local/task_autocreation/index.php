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
 * @package   local_task_autocreation
 * @copyright 2022 amenitydev
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__."../../../config.php");
require_once("$CFG->dirroot/user/profile/lib.php");
require_once('./class/program_form.php');
require_once('./class/program.php');

$PAGE->set_url(new moodle_url($CFG->wwwroot.'/task_autocreation'));
$PAGE->set_context(\context_system::instance()); // ici on utilise le contexte le plus haut
$PAGE->set_title(get_string('titleos','local_task_autocreation'));

global $DB, $USER; // USER contains a lot of property for the user

$programform = new program_form();

echo $OUTPUT->header();

echo $OUTPUT->render_from_template('local_task_autocreation/explication',$USER);

if ($programform->is_cancelled()) {

} else if ($fromform = $programform->get_data()) {
  $filecontent = file_get_contents("$CFG->dirroot/local/task_autocreation/static/programs/$fromform->program");
  $content = simplexml_load_string($filecontent);
  if ($content == false){
    $params = [
      "msg" => "ERREUR Le contenu du fichier ne correspond pas à un document XML."
    ];
    echo $OUTPUT->render_from_template('local_task_autocreation/error',$params);
  }
  else{
    $program = program::fromxml($content);
    $startingdate = profile_user_record($USER->id)->admdate;
    if ($program == null){
      $params = [
        "msg" => "ERREUR Le fichier XML n'a pas la bonne structure."
      ];
      echo $OUTPUT->render_from_template('local_task_autocreation/error',$params);
    }
    elseif ($startingdate == 0){
      $params = [
        "msg" => "ERREUR Il vous faut définir une date d'admission (profil utilisateur)."
      ];
      echo $OUTPUT->render_from_template('local_task_autocreation/error',$params);
    }
    else{
      
      $program->addusers($USER,$startingdate);
      $program->saveascourse();
    }
  }
} else {
  $programform->set_data(array());
  $programform->display();
}

echo $OUTPUT->footer();
