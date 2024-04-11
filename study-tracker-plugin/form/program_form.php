<?php
global $CFG;
//moodleform is defined in formslib.php
require_once("$CFG->libdir/formslib.php");

class program_form extends moodleform {
    //Add elements to form
    public function definition() {
        global $CFG;

        $dirfiles = scandir("$CFG->dirroot/local/study_tracker/static/programs");
        $ignorefiles = [".", ".."];
        $filenameoptions = array();
        foreach($dirfiles as $filename){
            if (! in_array($filename,$ignorefiles)){
                $filecontent = file_get_contents("$CFG->dirroot/local/study_tracker/static/programs/$filename");
                $programname = simplexml_load_string($filecontent)['nameDoctorate'];
                $filenameoptions[$filename] = $programname;
            }
        }

       
        $mform = $this->_form; // Don't forget the underscore! 

        $mform->addElement('select', 'program', 'Choix de votre programme d\'études --> ', $filenameoptions);
        // $mform->addElement('date_selector', 'startingdate', 'Date de début');
        $mform->addElement('submit', 'submitbutton', 'Valider mon choix');
        
    }
    //Custom validation should be added here
    function validation($data, $files) {
        return array();
    }
}