<?php
//moodleform is defined in formslib.php
require_once("$CFG->libdir/formslib.php");

class program_form extends moodleform {
    //Add elements to form
    public function definition() {
        global $CFG;
       
        $mform = $this->_form; // Don't forget the underscore! 

        $mform->addElement('filepicker', 'programfile', get_string('file'), null,
                   array('maxbytes' => 1000, 'accepted_types' => '*'));
        $mform->addElement('submit', 'submitbutton', get_string('savechanges'));
        
    }
    //Custom validation should be added here
    function validation($data, $files) {
        return array();
    }
}