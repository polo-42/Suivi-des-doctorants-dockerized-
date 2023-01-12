<?php
global $CFG, $DB, $PAGE, $SITE, $OUTPUT, $USER;

require_once('../../config.php');
require_once("$CFG->dirroot/user/profile/lib.php");
require_once("./lib/functions.php");
$context = context_system::instance();
$user_profile = profile_user_record($USER->id);
$PAGE->set_context($context);
if ($user_profile->type === "doctorant") {
    $hr_timeline_data = display_timeline2_semester(4);
}
$params_timeline_hr = [
    'number_of_elements' => range(1,4),
    'semester' => $hr_timeline_data
];
$value = $_REQUEST["value"];
if($value == "semestrielle"){
    echo $OUTPUT->render_from_template('local_timeline_std/horizontal_timeline', $params_timeline_hr );

}
else{
    echo "WTFFF";
}
echo $OUTPUT->footer();