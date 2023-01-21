<?php
//moodleform is defined in formslib.php
require_once("$CFG->libdir/formslib.php");

class program_form extends moodleform {
    //Add elements to form
    public function definition() {
        global $CFG;

        $dirfiles = scandir("$CFG->dirroot/local/task_autocreation/static/programs");
        $ignorefiles = [".", ".."];
        $filenameoptions = array();
        foreach($dirfiles as $filename){
            if (! in_array($filename,$ignorefiles)){
                $filenameoptions[$filename] = $filename;
            }
        }

       
        $mform = $this->_form; // Don't forget the underscore! 

        $mform->addElement('select', 'program', 'Votre programme d\'études', $filenameoptions);
        $mform->addElement('date_selector', 'startingdate', 'Date de début');
        $mform->addElement('submit', 'submitbutton', get_string('submit'));
        
    }
    //Custom validation should be added here
    function validation($data, $files) {
        return array();
    }
}