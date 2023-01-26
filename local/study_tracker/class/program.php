<?php
global $CFG;

require_once('./class/step.php');
require_once('./class/task.php');
require_once('./class/resource.php');
require_once('./class/user.php');
require_once('./class/semester.php');
require_once("$CFG->dirroot/course/lib.php");
require_once("$CFG->dirroot/course/modlib.php");
require_once(dirname(__FILE__).'/../../../config.php');

class program{

    private string $name;
    private array $tasks;
    private array $steps;
    private object $course;
    private array $adjacencylist;
    private array $initialtasks;
    private user $student;
    private array $supervisors;
    private int $startingdate;

    private $resources;
    /**
     * Summary of __construct : student program as a set of tasks and steps
     * @param string $name
     * @param array $tasks
     * @param array $steps
     * @param ?array $resources 
     */
    public function __construct(string $name, array $tasks, array $steps, array $resources = array()){
        $this->name = $name;
        $tasksasdict = array();
        foreach($tasks as $task){
            $tasksasdict += [$task->getid() => $task];
        }
        $this->tasks = $tasksasdict;
        $stepsasdict = array();
        foreach ($steps as $step) {
            $stepsasdict += [$step->getid() => $step];
        }
        $resourcesasarray = array();
        foreach($resources as $resource){
            if (! is_null($resource->gettaskid())){
                $this->tasks[$resource->gettaskid()]->addresource($resource);
            }
            else{
                array_push($resourcesasarray, $resource);
            } 
        }
        $this->resources = $resourcesasarray;
        $this->steps = $stepsasdict;
        $this->createadjacencylist();
    }

    /**
     * Summary of fromxml : create a program from its xml representation (must follow the dtd)
     * @param SimpleXMLElement $xml
     * @return program
     */
    public static function fromxml(SimpleXMLElement $xml): program{
        $name = $xml['nameDoctorate'];
        $tasksasarray = array();
        $stepsasarray = array();
        $resourcesasarray = array();
        foreach($xml->children() as $node){
            if ($node->getName() === 'task'){
                $task = task::fromnode($node);
                array_push($tasksasarray, $task);
            } 
            elseif ($node->getName() === 'step') {
                $step = step::fromnode($node);
                array_push($stepsasarray, $step);
            }
            elseif ($node->getName() === 'resources'){
                foreach($node->children() as $resource){
                    array_push($resourcesasarray,resource::fromnode($resource));
                }
            }
        }
        return new self($name, $tasksasarray, $stepsasarray, $resourcesasarray);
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
        $datacourse->enablecompletion = 1;
        $category = $DB->get_record('course_categories',['name' => 'phd']); // get course id
        $datacourse->category = $category->id;
        $this->course = create_course($datacourse);

        foreach($this->steps as $step){
            $step->saveassection($this->course);
        }

        foreach($this->initialtasks as $taskid){
            $this->tasks[$taskid]->saveasmodule($this->course, $this->steps, $this->startingdate, null);
            $this->createmodulerecursively($taskid);
        }
 
        foreach($this->resources as $resource){
            $resource->saveasmodule($this->course);
        }

        if (isset($this->student)){
            $this->enrolstudent($this->course);
        }
        if (isset($this->supervisors)){
            $this->enrolsupervisors($this->course);
        }
    }

    /**
     * Summary of addusers : add a student and all its supervisors in the program
     * @param object $student
     * @param int $startingdate from which the student has begin its study
     * @return void
     */
    public function addusers(object $student,int $startingdate) : void{
        $this->student = user::fromid($student->id);
        $this->name = "$this->name de  $this->student";
        $this->startingdate = $startingdate;

        
        $this->supervisors = $this->student->getsupervisors();
    }


    /**
     * Summary of createadjacencylist 
     * @return void
     */
    private function createadjacencylist() : void{
        $adjacencylist = array_fill_keys(array_keys($this->tasks),array());
        $initialtasks = array();
        foreach($this->tasks as $task){
            if (is_null($task->getprevioustaskid())){
                array_push($initialtasks,$task->getid());
            }
            else{
                array_push($adjacencylist[$task->getprevioustaskid()], $task->getid());
            }
        }
        $this->adjacencylist = $adjacencylist;
        $this->initialtasks = $initialtasks;
    }

    /**
     * Summary of createmodulerecursively : followring the adjacency list
     * @param string $currenttaskid
     * @return void
     */
    private function createmodulerecursively(string $currenttaskid) : void{
        foreach($this->adjacencylist[$currenttaskid] as $taskid){
            $this->tasks[$taskid]->saveasmodule($this->course, $this->steps, $this->startingdate, $this->tasks[$currenttaskid]);
            $this->createmodulerecursively($taskid);
        }
    }   

    /**
     * Summary of enrolstudent : enrol student in the course
     * @param object $course
     * @return void
     */
    private function enrolstudent(object $course) : void{
        global $DB;

        $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual']);
        $enrolplugin = enrol_get_plugin($instance->enrol);
        $enrolplugin->enrol_user($instance, $this->student->getid(), 5);
    }

    /**
     * Summary of enrolsupervisors : enrol all supervisors in the course
     * @param object $course
     * @return void
     */
    private function enrolsupervisors(object $course) : void{
        global $DB;

        $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual']);
        $enrolplugin = enrol_get_plugin($instance->enrol);
        foreach($this->supervisors as $supervisor){
            $enrolplugin->enrol_user($instance, $supervisor->id, 3);
        }
    }

    /**
     * Summary of frommdlcourse : intialize program with informations which is in a moodle course
     * @param object $student
     * @return bool|program : return false if student is enrol in no courses
     */
    public static function frommdlcourse(object $student){
        $mdlcourses = array_values(enrol_get_all_users_courses($student->id));
        if (!empty($mdlcourses)){
            $mdlcourse = $mdlcourses[0]; // FIX
    
            $name = $mdlcourse->shortname;
            $steps = step::frommdlcourse($mdlcourse);
            $tasks = task::frommdlcourse($mdlcourse);

            $result = new self($name,$tasks,$steps);
            $result->course = $mdlcourse;
            $userprofile = profile_user_record($student->id);
            $result->addusers($student, $userprofile->admdate);

            return $result;
        } 
        else return false;
    }

    /**
     * Summary of gettimelinedata : get task copies which are usable for templates (no encapsulation)
     * @return array : list of tasks (stdClass)
     */
    public function gettimelinedata() : array{
        $timelinedata = array();
        foreach ($this->tasks as $task) {
            $taskdata = new stdClass();
            $taskdata->fullname = $task->getname();
            $taskdata->description = $task->getdescription();
            $taskid = $task->getid();
            $taskdata->link = "../../mod/assign/view.php?id=$taskid";
            $duedate = $task->gettimeout();
            $taskdata->remainingsemesters = semester::getsemesters($this->startingdate, $duedate);
            $remaining = date_diff(new DateTime("@$this->startingdate"),new DateTime("@$duedate")); 
            $taskdata->remainingmonths = ($remaining->y * 12);
            $taskdata->interval = date_diff(new DateTime("now"),new DateTime("@$duedate"));
            $taskdata->duedate = $duedate;
            $taskdata->iscomplete = ($task->iscomplete()) ? true : false;
            $taskdata->isuptodate = ((!$task->iscomplete()) && ($task->gettimeout() - time()) < 0) ? false : true;
            array_push($timelinedata, $taskdata);
        }
        return $timelinedata;
    }

    /**
     * Summary of gettimelinestudent : get student copy which are usable for template (no encapsulation)
     * @return object (stdClass)
     */
    public function gettimelinestudent() : object{
        $result = new stdClass();
        $result->firstname = $this->student->getfirstname();
        $result->lastname = $this->student->getlastname();
        return $result;
    }

    /**
     * Summary of getstartingdate
     * @return int
     */
    public function getstartingdate(){
        return $this->startingdate;
    }
}