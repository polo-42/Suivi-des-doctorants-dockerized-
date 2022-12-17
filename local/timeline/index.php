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
 * @package     local_timeline
 * @copyright   2022 Huynh<Hoai-Tri.Huynh@etu.unige.ch>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

global $CFG, $DB, $PAGE, $SITE, $OUTPUT, $USER;

require_once('../../config.php');
require_once("$CFG->dirroot/user/profile/lib.php");
require_once("./lib/functions.php");
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/timeline/index.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title($SITE->fullname);
$PAGE->set_heading(get_string('pluginname', 'local_timeline'));

echo $OUTPUT->header();
echo '<head>';
echo '<link rel="stylesheet" href="style.css">';
echo '</head>';

echo '<div class="container-fluid">';
echo '<div class="main-card mb-3 card">';
echo '<div class="card-body">';
echo '<h5 class="card-title">Tâches en cours</h5>';
echo '<div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">';

// Récupération du profile de l'utilisateur connecté
$user_profile = profile_user_record($USER->id);
if ($user_profile->type === "doctorant") {
  display_timeline();
}

echo $OUTPUT->footer();

/*
 echo '<div class="vertical-timeline-item vertical-timeline-element">';
 echo '<div>';
 echo '<span class="vertical-timeline-element-icon bounce-in">';
 echo '<i class="badge badge-dot badge-dot-xl badge-success"> </i>';
 echo '</span>';
 echo '<div class="vertical-timeline-element-content bounce-in">';
 echo '<h4 class="timeline-title">Purchase new hosting plan</h4>';
 echo '<p>Purchase new hosting plan as discussed with development team, today at <a href="javascript:void(0);" data-abc="true">10:00 AM</a></p>';
 echo '<span class="vertical-timeline-element-date">10:30 PM</span>';
 echo '</div>';
 echo '</div>';
 echo '</div>';

 echo '<div class="vertical-timeline-item vertical-timeline-element">';
 echo '<div>';
 echo '<span class="vertical-timeline-element-icon bounce-in">';
 echo '<i class="badge badge-dot badge-dot-xl badge-warning"> </i>';
 echo '</span>';
 echo '<div class="vertical-timeline-element-content bounce-in">';
 echo '<p>Another conference call today, at <b class="text-danger">11:00 AM</b></p>';
 echo '<p>Yet another one, at <span class="text-success">1:00 PM</span></p>';
 echo '<span class="vertical-timeline-element-date">12:25 PM</span>';
 echo '</div>';
 echo '</div>';
 echo '</div>';
 echo '';
 echo '';

 echo '<div class="vertical-timeline-item vertical-timeline-element">';
 echo '<div>';
 echo '<span class="vertical-timeline-element-icon bounce-in">';
 echo '<i class="badge badge-dot badge-dot-xl badge-warning"> </i>';
 echo '</span>';
 echo '<div class="vertical-timeline-element-content bounce-in">';
 echo '<p>Another conference call today, at <b class="text-danger">11:00 AM</b></p>';
 echo '<p>Yet another one, at <span class="text-success">1:00 PM</span></p>';
 echo '<span class="vertical-timeline-element-date">12:25 PM</span>';
 echo '</div>';
 echo '</div>';
 echo '</div>';
 echo '';
 echo '';
 echo '';
 echo '';
*/

 echo '</div>';
 echo '</div>';
 echo '</div>';
 echo '';
 echo '</div>';





echo '<div class="container-fluid">';
echo '<div class="row">';
echo '<div class="col-lg-12">';
echo '<div class="card">';
echo '<div class="card-body">';

echo '<select name="vue" id="vue_timeline">';
echo '<option value="semestrielle">Semestrielle</option>';
echo '<option value="mensuelle">Mensuelle</option>';
echo '</select>';

echo '<h4 class="card-title mb-5">Vue semestrielle</h4>';
echo '';
echo '<div class="hori-timeline" dir="ltr">';
echo '<ul class="list-inline events">';

foreach (range(0, 3) as $number) {
    echo '<li class="list-inline-item event-list">';
    echo '<div class="px-4">';
    echo '<div class="event-date bg-soft-primary text-primary">';
    //echo html_writer::tag('h5', userdate($m->timerendu), array('class' => 'font-size-16'));
    if($number == 0){
        echo 'Semestre actuel';
    }
    elseif($number == 1){
        echo 'Semestre prochain';
    }
    else{
        echo 'Semestre +';
        echo $number;
    }

    echo '</div>';

    foreach ($messages as $m){
        $countdown = floor((($m->timerendu)- time())/15768000);
        if($countdown == $number){
            echo html_writer::tag('span', $m->cours, array('class' => 'vertical-timeline-element-date'));
        echo '<div>';
        echo '<a href="#" class="btn btn-primary btn-sm">Voir plus...</a>';

        echo '</div>';
        }

    }



    echo '</div>';
    echo '</li>';
}
/*
foreach ($messages as $m) {
    echo '<li class="list-inline-item event-list">';
    echo '<div class="px-4">';
    echo '<div class="event-date bg-soft-primary text-primary">';
    //echo html_writer::tag('h5', userdate($m->timerendu), array('class' => 'font-size-16'));
    echo userdate($m->timerendu);
    echo '</div>';
    echo html_writer::tag('h5', $m->message, array('class' => 'font-size-16'));
    echo '<p class="text-muted">It will be as simple as occidental in fact it will be Occidental Cambridge friend</p>';
    echo '<div>';
    echo '<a href="#" class="btn btn-primary btn-sm">Read more</a>';
    echo '</div>';
    echo '</div>';
    echo '</li>';

    echo html_writer::start_tag('div', array('class' => 'card'));
    echo html_writer::start_tag('div', array('class' => 'card-body'));
    echo html_writer::tag('p', $m->message, array('class' => 'card-text'));
    echo html_writer::start_tag('p', array('class' => 'card-text'));
    echo html_writer::tag('small', userdate($m->timerendu), array('class' => 'text-muted'));
    echo html_writer::end_tag('p');
    echo html_writer::end_tag('div');
    echo html_writer::end_tag('div');
}




echo '<li class="list-inline-item event-list">';
echo '<div class="px-4">';
echo '<div class="event-date bg-soft-success text-success">5 June</div>';
echo '<h5 class="font-size-16">Event Two</h5>';
echo '<p class="text-muted">Everyone realizes why a new common language one could refuse translators.</p>';
echo '<div>';
echo '<a href="#" class="btn btn-primary btn-sm">Read more</a>';
echo '</div>';
echo '</div>';
echo '</li>';

echo '<li class="list-inline-item event-list">';
echo '<div class="px-4">';
echo '<div class="event-date bg-soft-danger text-danger">7 June</div>';
echo '<h5 class="font-size-16">Event Three</h5>';
echo '<p class="text-muted">If several languages coalesce the grammar of the resulting simple and regular</p>';
echo '<div>';
echo '<a href="#" class="btn btn-primary btn-sm">Read more</a>';
echo '</div>';
echo '</div>';
echo '</li>';
echo '<li class="list-inline-item event-list">';
echo '<div class="px-4">';
echo '<div class="event-date bg-soft-warning text-warning">8 June</div>';
echo html_writer::tag('h5', get_string('okok', 'local_greetings'), array('class' => 'font-size-16'));
echo '<p class="text-muted">Languages only differ in their pronunciation and their most common words.</p>';
echo '<div>';
echo '<a href="#" class="btn btn-primary btn-sm">Read more</a>';
echo '</div>';
echo '</div>';
echo '</li>';*/

echo '</ul>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '<!-- end card -->';
echo '</div>';
echo '</div>';
/*
$messageform->display();

$messageform = new local_greetings_message_form();


if ($data = $messageform->get_data()) {
    $message = required_param('message', PARAM_TEXT);

    if (!empty($message)) {
        $record = new stdClass;
        $record->message = $message;
        $record->timerendu = time();

        $DB->insert_record('local_greetings_messages', $record);
    }
}
*/
echo $OUTPUT->footer();
