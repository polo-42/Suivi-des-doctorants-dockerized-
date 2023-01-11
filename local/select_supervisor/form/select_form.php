<?php
global $CFG;
defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . '/formslib.php');

class local_select_supervisor_select_form extends moodleform
{
    public function definition()
    {
        global $DB;
        $select_form = $this->_form;
        $supervisors = $DB->get_recordset_sql("SELECT u.firstname, u.lastname, u.id FROM {user} as u, {user_info_data} as uid WHERE uid.data='superviseur' AND uid.userid=u.id");
        $options = array();
        foreach ($supervisors as $s) {
            $options[$s->id] = $s->firstname . " " . $s->lastname;
            //array_push($options, $s->id, $s->firstname . " " . $s->lastname);
        }
        $select_form->addElement('select', 'supervisor', get_string('message', 'local_select_supervisor'), $options);
        $select_form->setType('supervisor', PARAM_TEXT);
        $submitlabel = get_string('submit', 'local_select_supervisor');
        $select_form->addElement('submit', 'submitmessage', $submitlabel);
    }

}