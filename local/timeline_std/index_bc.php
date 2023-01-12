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

global $CFG, $DB, $PAGE, $SITE, $OUTPUT, $USER;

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
    $timeline_data = display_timeline(3);
    // timeline_data = [etape1, etape2, etape3,...]
    
    $hr_timeline_data = display_timeline2_semester(4);

}
else{
    die("Vous n'êtes pas autorisé à visiter cette page");
}
$params_timeline_overview = [
    'activities' => $timeline_data,
  ];

$params_timeline_hr = [
    'number_of_elements' => range(1,4),
    'semester' => $hr_timeline_data
];

echo $OUTPUT->render_from_template('local_timeline_std/vertical_timeline', $params_timeline_overview);
echo $OUTPUT->render_from_template('local_timeline_std/intro_hr_timeline', $params_timeline_hr );

echo $OUTPUT->render_from_template('local_timeline_std/horizontal_timeline', $params_timeline_hr );

echo $OUTPUT->footer();
