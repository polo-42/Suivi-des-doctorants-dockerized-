<?php
require_once('./class/graph.php');
require_once('./class/step.php');
require_once('./class/task.php');
require_once("$CFG->dirroot/course/lib.php");
require_once(dirname(__FILE__).'/../../../config.php');

class program{

    private $name;
    private $tasks;
    private $steps;

    /**
     * Summary of __construct
     * @param string $name
     * @param array $tasks
     * @param array $steps
     */
    public function __construct(string $name, array $tasks, array $steps){
        $this->name = $name;
        $this->tasks = new graph($tasks);
        $stepsasdict = array();
        foreach ($steps as $step) {
            $stepsasdict += [$step->getId() => $step];
        }
        $this->steps = $stepsasdict;
    }
    /**
     *  
     */
    public function saveascourse(){
        global $DB;

        $datacourse = new stdClass();
        $datacourse->shortname = $this->name;
        $datacourse->fullname = $this->name;
        $category = $DB->get_record('course_categories',['name' => 'phd']); // get course id
        $datacourse->category = $category->id;
        $course = create_course($datacourse);

        $sections = array();
        foreach($this->steps as $stepid => $step){
            $datastep = new stdClass();
            $datastep->name = $step->getName();
            $section = course_create_section($course);
            course_update_section($course, $section, $datastep);
            $sections += [$step->getId() => $section];
        }

        foreach($this->tasks->getElements() as $task){
            $datamodule = self::getmoduleinfo($task);
            $datamodule->course = $course->id;
            $datamodule->section = $sections[$task->getstep()]->section;
            $module = create_module($datamodule);
        }
    }

    /**
     * Summary of fromxml : create a program from its xml representation (must follow the dtd)
     * @param SimpleXMLElement $xml
     * @return program|null
     */
    public static function fromxml(SimpleXMLElement $xml): program|null{
        $name = $xml->getName();
        $tasksasarray = array();
        $stepsasarray = array();
        foreach($xml->children() as $node){
            if ($node->getName() === 'task'){
                $task = task::fromnode($node);
                array_push($tasksasarray, $task);
            }
            elseif($node->getName() === 'step'){
                $step = step::fromnode($node);
                array_push($stepsasarray,$step);
            }
            else{

            }
        }
        return new self($name, $tasksasarray, $stepsasarray);
    }

    private static function getmoduleinfo(task $task) : object{
        $datamodule = new stdClass();
        $datamodule->modulename = match($task->gettype()){
            'submit' => 'assign',
            'attend' => 'choice',
            'defend' => 'choice',
        };
        $datamodule->name = strval($task->getaction());
        $datamodule->visible = 1;
        $datamodule->introeditor = ['text' => $datamodule->name,'format' => 1];
        $datamodule->submissiondrafts = 1;
        $datamodule->requiresubmissionstatement = 1;
        $datamodule->alwaysshowdescription = 1;
        $datamodule->sendnotifications = 1;
        $datamodule->sendlatenotifications = 1;
        $datamodule->duedate = 1000; // a changer
        $datamodule->allowsubmissionsfromdate = 0;
        $datamodule->grade = 0;
        $datamodule->completionsubmit = 1;
        $datamodule->cutoffdate = 0;
        $datamodule->gradingduedate = $datamodule->duedate;
        $datamodule->teamsubmission = 0;
        $datamodule->requireallteammemberssubmit = 0;
        $datamodule->blindmarking = 0;
        $datamodule->hidegrader = 0;
        $datamodule->revealidentities = 0;
        $datamodule->attemptreopenmethod = 'untilpass';
        $datamodule->maxattempts = -1;
        $datamodule->markingworkflow = 0;
        $datamodule->markingallocation = 0;
        $datamodule->sendstudentnotifications = 1;
        $datamodule->preventsubmissionnotingroup = 0;

        return $datamodule;
    }

}