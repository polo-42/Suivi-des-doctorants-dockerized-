<?php
defined('MOODLE_INTERNAL') || die();
function get_timeline_std()
{
    global $DB, $USER;
    $activities = array();
    $user_courses = enrol_get_all_users_courses($USER->id);

    foreach ($user_courses as $key => $value) {
        $activity = $DB->get_recordset_sql(
            "SELECT distinct * FROM {assign} WHERE course = $key;"
        );
        foreach ($activity as $act) {
            if (array_key_exists($act->duedate, $activities)) {
                array_push($activities[$act->duedate], $act);
            } else {
                $activities[$act->duedate] = array($act);
            }
        }
    }
    // On trie les dates
    ksort($activities);
    return $activities;

}

function display_timeline() {
    global $DB;
    echo '<head>';
    echo '<link rel="stylesheet" href="style.css">';
    echo '</head>';
    echo '<div class="container-fluid">';
    echo '<div class="main-card mb-3 card">';
    echo '<div class="card-body">';
    echo '<h5 class="card-title">Tâches en cours</h5>';
    echo '<div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">';

    $timeline_activities = get_timeline_std();
    foreach($timeline_activities as $dd=>$act) {
        foreach($act as $at) {
          $courses = $DB->get_records_sql("SELECT * FROM {course} WHERE id = $at->course");
          foreach ($courses as $cr) {
               $countdown = floor((($dd)- time())/86400);
               echo '<div class="vertical-timeline-item vertical-timeline-element">';
               echo '<div>';
               echo '<span class="vertical-timeline-element-icon bounce-in">';
               echo '<i class="badge badge-dot badge-dot-xl badge-success"> </i>';
               echo '</span>';
               echo '<div class="vertical-timeline-element-content bounce-in">';
               echo html_writer::tag('h4', $cr->fullname, array('class' => 'timeline-title'));
               echo html_writer::tag('p', $at->name);
               echo '<span class="vertical-timeline-element-date">';
               if($countdown <= 0){
                   echo html_writer::tag('p', "à rendre aujourd'hui", array('class' => 'text-date'));
               }
               elseif($countdown <= 6){
                   echo html_writer::tag('p', strval($countdown)." jours restants", array('class' => 'text-date'));
               }
               elseif($countdown <= 175){
                   $countdown = floor($countdown/7);
                   echo html_writer::tag('p', strval($countdown)." semaines restantes", array('class' => 'text-date'));
               }
               else{
                   $countdown = floor($countdown/182.5);
                   if($countdown != 1){
                       echo html_writer::tag('p', strval($countdown)." semestres restants", array('class' => 'text-date'));
                   }
                   else{
                       echo html_writer::tag('p', strval($countdown)." semestre restant", array('class' => 'text-date'));
                   }

               }
               echo '</span>';
               echo '</div>';
               echo '</div>';
               echo '</div>';
          }
        }
    }
}
