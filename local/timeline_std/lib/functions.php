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

function display_timeline($max_display_etape, $isSemester) {
    global $DB;
    $timeline_activities = get_timeline_std();
    $timeline_data = array();
    $number = 0;
    foreach($timeline_activities as $dd=>$act) {
        foreach($act as $at) {
          $courses = $DB->get_records_sql("SELECT * FROM {course} WHERE id = $at->course");
          foreach ($courses as $cr) {
            $number += 1;
            $countdown = (($dd)- time())/86400;
            

            $etape_data = new stdClass();
            $etape_data->fullname = $cr->fullname;
            $etape_data->description = $at->name;
            $dd_string = '';
            if($countdown <= 0){
                $dd_string = get_string('deadlineover', 'local_timeline_std');
            }
            if($countdown <= 1){
                $dd_string = get_string('todaydeadline', 'local_timeline_std');
            }
            elseif($countdown <= 2){
                $dd_string = get_string('daydeadline', 'local_timeline_std');
            }
            elseif($countdown <= 6){
                $dd_string = strval(floor($countdown)). get_string('daysdeadline', 'local_timeline_std');
            }
            elseif($countdown <= 175){
                $countdown = floor($countdown/7);
                if($countdown != 1){
                    $dd_string = strval($countdown).get_string('weeksdeadline', 'local_timeline_std');
                    }
                else{
                    $dd_string = get_string('weekdeadline', 'local_timeline_std');
                    }
            }
            else{
                if($isSemester){
                    $countdown = floor($countdown/182.5);
                    if($countdown != 1){
                        $dd_string = strval($countdown).get_string('semestersdeadline', 'local_timeline_std');
                        }
                    else{
                        $dd_string = get_string('semesterdeadline', 'local_timeline_std');
                        }
                }
                else{
                    $countdown = floor($countdown/30);
                    if($countdown != 1){
                        $dd_string = strval($countdown).get_string('monthsdeadline', 'local_timeline_std');
                        }
                    else{
                        $dd_string = get_string('monthdeadline', 'local_timeline_std');
                        }
                }
               }
            $etape_data->due_date = $dd_string;
            if($number == $max_display_etape){
                break;
                }
            }
        }
        array_push($timeline_data,$etape_data);
        if($number == $max_display_etape){
            break;
        }
    }
    return $timeline_data;
}

function display_timeline_semester($start, $end, $isSemester) {
    global $DB;
    $timeline_activities = get_timeline_std();
    $timeline_data = array();
    $number = 0;
    $initial_due_date = $start;
    $array_by_semester = [];
    $has_etapes = false;
    
    foreach($timeline_activities as $dd=>$act) {
        $number += 1;
        if($isSemester){
            $countdown = floor((($dd)- time())/15768000);
        }
        else{
            $countdown = floor((($dd)- time())/2592000);
        }
       
        $number2 = 0;
        foreach($act as $at) {
            $number2 += 1;
            $courses = $DB->get_records_sql("SELECT * FROM {course} WHERE id = $at->course");
            $number3 = 0;
            foreach ($courses as $cr) {
                $number3 += 1;
                $etape_data = new stdClass();
                $etape_data->fullname = $cr->fullname;
                $etape_data->link ="../../course/view.php?id=". strval($cr->id);
                $etape_data->description = $at->name;
                $etape_data->due_date = $countdown;
                if($countdown >= $start){
                    while($countdown!=$initial_due_date){
                        if($initial_due_date >= $end && $initial_due_date%4  ==0){
                            break 3;
                        }
                        $timeline_class_data = new stdClass();
                        $timeline_class_data->etapes= $timeline_data;
                        $array_by_semester[$initial_due_date-$start]=$timeline_class_data;
                        $timeline_data = array();
                        $initial_due_date += 1;
                        
                    }
                    $has_etapes = true;
                    array_push($timeline_data,$etape_data);
                }


                
            }
        
        }
        
        //$ordrered_timeline_data[strval($countdown)." semestre"] = $timeline_data;
        
        //[objet1, objet2, ...]
    }
    if($has_etapes){
        while($initial_due_date < $end || $initial_due_date%4  !=0){
            $timeline_class_data = new stdClass();
            $timeline_class_data->etapes= $timeline_data;
            $array_by_semester[$initial_due_date-$start]=$timeline_class_data;
            $timeline_data = array();
            $initial_due_date += 1;
        }
        return $array_by_semester;
    }
    else{
        $timeline_data = array();
        $etape_data = new stdClass();
        $etape_data->fullname = get_string('refresh', 'local_timeline_std');
        $etape_data->no_data = get_string('nodata', 'local_timeline_std');
        array_push($timeline_data,$etape_data);
        $timeline_class_data = new stdClass();
        $timeline_class_data->etapes= $timeline_data;
        $array_by_semester = [];
        $array_by_semester[0]=$timeline_class_data;
        return $array_by_semester;
    }

}
