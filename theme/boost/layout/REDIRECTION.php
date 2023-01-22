<?php
global $CFG, $USER;

if(isloggedin()){
    if (profile_user_record($USER->id)->type === "superviseur") {
        redirect("$CFG->wwwroot/local/supervisor_view");
    }
    elseif ((profile_user_record($USER->id)->type === "conseiller")){
        redirect("$CFG->wwwroot/local/study_advisor_view");
    }else{
        redirect("$CFG->wwwroot/local/timeline_std");
    }
}
else {
    redirect("$CFG->wwwroot/login");
}
