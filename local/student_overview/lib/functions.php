<?php
defined('MOODLE_INTERNAL') || die();

function tomonth($timestamp){
  $days = floor($timestamp / (60*60*24));
  $months = floor($days / (30));

  return $months;
}

function get_timeline_std($userid)
{
    global $DB, $USER;
    $activities = array();
    $user_courses = enrol_get_all_users_courses($userid);
    foreach ($user_courses as $key => $value) {
        $activity = $DB->get_records_sql(
            "SELECT distinct * FROM {assign} WHERE course = ".$key
        );
        foreach ($activity as $act) {
            $activity = new stdClass();
            $activity->name = $act->name;
            $activity->duedate = userdate($act->duedate);
            $activity->remainingtime = tomonth($act->duedate-time())+1;
            $activity->color = '#42f560';
            if ($activity->remainingtime <= 0){
              $activity->color = '#f54242';
            }
            if ($activity->remainingtime <= 4){
              $activity->color = '#f5bf42';
            }
            array_push($activities, $activity);
        }
    }
    // On trie les dates
    return $activities;
}

function display_timeline() {
    global $DB;
    $timeline_activities = get_timeline_std();
    foreach($timeline_activities as $dd=>$act) {
        foreach($act as $at) {
            $courses = $DB->get_recordset_sql("SELECT * FROM {course} WHERE id = $at->course");
            foreach ($courses as $cr) {
                echo "Cours : $cr->fullname <br>";
                echo "Activité : $at->name <br>";
                echo "A soumettre : " . userdate($dd) . "<hr>";
            }
        }
    }
}
