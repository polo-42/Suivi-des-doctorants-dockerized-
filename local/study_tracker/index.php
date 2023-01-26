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

require_once('../../config.php');
require_once("$CFG->dirroot/user/profile/lib.php");
require_once("./class/program.php");
require_once("./class/user.php");

global $USER;
$userprofile = profile_user_record($USER->id);

if ($userprofile->type === "doctorant"){
    if (program::frommdlcourse($USER)){
        redirect("view.php?usertype=student");
    }
    else{
        $student = user::fromid($USER->id);
        if ($student->getsupervisors()){
            redirect("addprogram.php");
        }
        else{
            redirect("addsupervisor.php");
        }
    }
    
}
elseif ($userprofile->type === "superviseur"){
    redirect("view.php?usertype=supervisor");
}
elseif ($userprofile->type === "conseiller"){
    redirect("view.php?usertype=advisor");
}
elseif ($userprofile->type === "directeur"){
    redirect("view.php?usertype=director");
}
else{
    \core\notification::error("Il manque le champ type dans votre profil utilisateur");
}
