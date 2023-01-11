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

function display_timeline($max_display_etape) {
    global $DB;
    $timeline_activities = get_timeline_std();
    $timeline_data = array();
    $number = 0;
    foreach($timeline_activities as $dd=>$act) {
        foreach($act as $at) {
          $courses = $DB->get_records_sql("SELECT * FROM {course} WHERE id = $at->course");
          foreach ($courses as $cr) {
            $number += 1;
            $countdown = floor((($dd)- time())/86400);

            $etape_data = new stdClass();
            $etape_data->fullname = $cr->fullname;
            $etape_data->description = $at->name;
            $dd_string = '';
            if($countdown <= 0){
                $dd_string = "à rendre aujourd'hui";
            }
            elseif($countdown <= 6){
                $dd_string = strval($countdown)." jours restants";
            }
            elseif($countdown <= 175){
                $countdown = floor($countdown/7);
                $dd_string = strval($countdown)." semaines restantes";
            }
            else{
                $countdown = floor($countdown/182.5);
                if($countdown != 1){
                    $dd_string = strval($countdown)." semestres restants";
                    }
                else{
                    $dd_string = "1 semestre restant";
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

function display_timeline_semester($max_display_collumn, $isSemester) {
    global $DB;
    $timeline_activities = get_timeline_std();
    $timeline_data = array();
    $number = 0;
    $initial_due_date = 1;
    $array_by_semester = [];
    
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
                $etape_data->description = $at->name;
                $etape_data->due_date = $countdown;

                while($countdown!=$initial_due_date){
                    $timeline_class_data = new stdClass();
                    $timeline_class_data->etapes= $timeline_data;
                    $array_by_semester[$initial_due_date-1]=$timeline_class_data;
                    $timeline_data = array();
                    $initial_due_date += 1;
                }
                array_push($timeline_data,$etape_data);
                
                }
            
            }
        if($number == $max_display_collumn+1){
            break;
        }
        //$ordrered_timeline_data[strval($countdown)." semestre"] = $timeline_data;
        
        //[objet1, objet2, ...]
    }

    /*
    foreach($ordrered_timeline_data as $x => $x_value) {
        echo "Key=" . $x . ", Value=";
        foreach($x_value as $b){
            $arr=(array)$b;
            print_r($arr);
        }
        echo "<br>";
    }
    echo $number;
    echo $number2;
    echo $number3;
    */
    print($array_by_semester);
    return $array_by_semester;
}
