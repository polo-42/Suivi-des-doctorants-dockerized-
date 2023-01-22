<?php
global $CFG, $USER, $DB;

if(isloggedin()){
    if (profile_user_record($USER->id)->type === "superviseur") {
        redirect("$CFG->wwwroot/local/supervisor_view");
    }
    elseif ((profile_user_record($USER->id)->type === "conseiller")){
        redirect("$CFG->wwwroot/local/study_advisor_view");
    }else{
        $supervisor = $DB->get_record('local_select_supervisor', array("id_phd" => $USER->id), $fields = '*', $strictness = IGNORE_MISSING);
        $program = $DB->get_record('user_enrolments', array("userid" => $USER->id), $fields = '*', $strictness = IGNORE_MISSING);
        if ($supervisor == false){
            redirect("$CFG->wwwroot/local/select_supervisor");
        }
        elseif($program == false){
            redirect("$CFG->wwwroot/local/task_autocreation");
        }
        else{
            redirect("$CFG->wwwroot/local/timeline_std");
        }
    }
}
else {
    redirect("$CFG->wwwroot/login");
}
