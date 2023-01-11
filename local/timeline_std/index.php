<head>
    <link rel="stylesheet" href="style.css">
</head>
<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>;.

/**
 * @package     local_timeline_std
 * @copyright   2022 Huynh<Hoai-Tri.Huynh@etu.unige.ch>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

global $CFG, $DB, $PAGE, $SITE, $OUTPUT, $USER, $SESSION;


require_once('../../config.php');
require_once("$CFG->dirroot/user/profile/lib.php");
require_once("./lib/functions.php");

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/timeline_std/index.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title($SITE->fullname);
$PAGE->set_heading(get_string('pluginname', 'local_timeline_std'));

echo $OUTPUT->header();

// Récupération du profile de l'utilisateur connecté
$user_profile = profile_user_record($USER->id);

if ($user_profile->type === "doctorant") {

    //initialisation des paramtres de la timeline verticale et horizontale, par défaut on les affiche à la vue semestrielle, de semestre 0 à semestre 3.
    if(isset($SESSION->timeline_start)){
        if($SESSION->timeline_start < 0){
            $start = 0;
            $end = 3;
            $SESSION->timeline_start = $start;
            $SESSION->timeline_end = $end; 
        }
        else{
            $start = $SESSION->timeline_start;
            $end = $SESSION->timeline_end; 
        }
    
    }
    else{
        $start = 0;
        $end = 3;
        $SESSION->timeline_start = $start;
        $SESSION->timeline_end = $end; 
    }
    $isSesmesterView = true;
    $number_vertical_elements = 4;
    if(isset($_POST["vue"])){
        if($_POST["vue"]=="mensuelle"){
            $isSesmesterView = false;
        }
        elseif($_POST["vue"]=="semestrielle"){
            $isSesmesterView = true;
        }
        else{
            $isSesmesterView = true;
        }
    }

    else{
        $isSesmesterView = true;
    }
    $timeline_data = display_timeline($number_vertical_elements, $isSesmesterView); //récupération des données de la bd pour la timeline verticale
    //ici on initialise l'intervalle de temps pour la timeline horizontale. Par défaut: de semestre 0 à semestre 3.
    if(array_key_exists('arriere', $_POST)) {
        $start -= 4;
        $end -= 4;
        $SESSION->timeline_start = $start;
        $SESSION->timeline_end = $end;
        if($SESSION->timeline_start < 0){
            $start = 0;
            $end = 3;
            $SESSION->timeline_start = $start;
            $SESSION->timeline_end = $end; 
        }
    }
    else if(array_key_exists('avant', $_POST)) {
        $start += 4;
        $end += 4;
        $SESSION->timeline_start = $start;
        $SESSION->timeline_end = $end; 
    }
    else if(array_key_exists('debut', $_POST)) {
        $start = 0;
        $end = 3;
        $SESSION->timeline_start = $start;
        $SESSION->timeline_end = $end; 
    }
    //préparation et création de l'objet à envoyer dans mustache
    $vue = new stdClass();
    $vue->goback=get_string('goback', 'local_timeline_std');
    $vue->monthviewshort=get_string('monthviewshort', 'local_timeline_std');
    $vue->semesterviewshort=get_string('semesterviewshort', 'local_timeline_std');
    if(isset($_POST["vue"])){
        if($_POST["vue"]=="semestrielle"){
            $hr_timeline_data = display_timeline_semester($start, $end, true);
            $vue->view=get_string('semesterview', 'local_timeline_std');
            $vue->name=get_string('semester', 'local_timeline_std');
            $vue->isSemesterView=true;
        }
        else{
            $hr_timeline_data = display_timeline_semester($start, $end, false);
            $vue->view=get_string('monthview', 'local_timeline_std');
            $vue->name=get_string('month', 'local_timeline_std');
            $vue->isSemesterView=false;
        }
    
    }
    else{
        $hr_timeline_data = display_timeline_semester($start, $end, true);
        $vue->view=get_string('semesterview', 'local_timeline_std');
        $vue->name=get_string('semester', 'local_timeline_std');
        $vue->isSemesterView=true;
    
    }
    $params_timeline_vr = [
        'etapes_vr' => $timeline_data,
    ];
    $params_timeline_hr = [
        'number_of_elements' => range($start,$end),
        'colonne' => $hr_timeline_data,
        'view_title' => $vue,
    ];
    $params_timeline_overview = [
        'vertical_timeline' => $params_timeline_vr,
        'horizontal_timeline' => $params_timeline_hr
    ];
    echo $OUTPUT->render_from_template('local_timeline_std/main', $params_timeline_overview);
}
else{
    die(get_string('noaccesspage', 'local_timeline_std'));
}

