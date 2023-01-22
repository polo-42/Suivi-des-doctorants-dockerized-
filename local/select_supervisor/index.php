<?php
global $CFG, $DB, $PAGE, $OUTPUT, $USER;

require_once('../../config.php');
require_once("$CFG->dirroot/user/profile/lib.php");
require_once($CFG->dirroot . "/local/select_supervisor/form/select_form.php");
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/select_supervisor/index.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('pagetitle', 'local_select_supervisor'));
$PAGE->set_heading(get_string('pluginname', 'local_select_supervisor'));

echo $OUTPUT->header();

if (profile_user_record($USER->id)->type == "doctorant") {
    echo("Si vous possédez plusieurs superviseurs, veillez remplir à nouveau le formulaire.");
    $select_form = new local_select_supervisor_select_form();
    $select_form->display();
    if ($select_form->is_submitted()) {
        // Traitement du formulaire.
        $data = $select_form->get_data();
        $record = new stdClass();
        $record->id_supervisor = intval($data->supervisor);
        $record->id_phd = intval($USER->id);
        try {
            $DB->insert_record("local_select_supervisor", $record);
            \core\notification::success("Vous avez sélectionner un superviseur");
        } catch (dml_write_exception $dml_write_exception) {
            \core\notification::error("Vous avez déjà sélectionner ce superviseur");
            \core\notification::error($dml_write_exception->getMessage());
        }
    }
}
else{
    die('Vous n\'êtes pas autorisé à accéder à cette page');
}


echo $OUTPUT->footer();