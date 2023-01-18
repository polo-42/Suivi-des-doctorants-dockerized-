<?php
require_once('./class/step.php');
require_once('./class/task.php');
require_once("$CFG->dirroot/course/lib.php");
require_once("$CFG->dirroot/course/modlib.php");
require_once(dirname(__FILE__).'/../../../config.php');

class program{

    private $name;
    private $tasks;
    private $steps;
    private $course;

    /**
     * Summary of __construct : student program as a set of tasks and steps
     * @param string $name
     * @param array $tasks
     * @param array $steps
     */
    public function __construct(string $name, array $tasks, array $steps){
        $this->name = $name;
        $this->tasks = $tasks;
        $stepsasdict = array();
        foreach ($steps as $step) {
            $stepsasdict += [$step->getid() => $step];
        }
        $this->steps = $stepsasdict;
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
            elseif ($node->getName() === 'step') {
                $step = step::fromnode($node);
                array_push($stepsasarray, $step);
            }
        }
        return new self($name, $tasksasarray, $stepsasarray);
    }
    
    /**
     * Summary of saveascourse : create the course from program (set of tasks and steps)
     * @return void
     */
    public function saveascourse() : void {
        global $DB;

        $datacourse = new stdClass();
        $datacourse->shortname = $this->name;
        $datacourse->fullname = $this->name;
        $category = $DB->get_record('course_categories',['name' => 'phd']); // get course id
        $datacourse->category = $category->id;
        $this->course = create_course($datacourse);

        foreach($this->steps as $step){
            $step->saveassection($this->course);
        }

        foreach($this->tasks as $task){
            var_dump($task);
            echo '<br>';
            $task->saveasmodule($this->course, $this->steps);
        }
    }

}