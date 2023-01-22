<?php
global $CFG;

if(isloggedin()){
    redirect("$CFG->wwwroot/local/timeline_std");
}
else {
    redirect("$CFG->wwwroot/login");
}
