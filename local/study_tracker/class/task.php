<?php
require_once('./class/step.php');
require_once('./class/resource.php');
class task{
    private string $id;
    private string $name;
    private string $description;
    private string $type;
    private int $timeout;
    private ?string $previoustaskid;
    private string $stepid;
    private object $moduletask;
    private ?resource $resource;

    /**
     * Summary of __construct
     * @param string $id
     * @param string $name
     * @param string $description
     * @param string $type
     * @param int $timeout
     * @param string|null $previoustaskid
     * @param string $stepid
     */
    public function __construct(string $id,string $name,string $description, string $type, int $timeout, ?string $previoustaskid, string $stepid){
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->type = $type;
        $this->timeout = $timeout;
        $this->previoustaskid = $previoustaskid;
        $this->stepid = $stepid;
        $this->resource = null;
    }
    

    /**
     * Summary of fromnode : create task from a xml node
     * @param SimpleXMLElement $node a xml node that represent a task
     * @return task
     */
    public static function fromnode(SimpleXMLElement $node) : task{
        // attributes from node task in xml file
        $id = strval($node['taskID']);
        $stepid = strval($node['step']);
        $actor = isset($node['actor']) ? strval($node['actor']) : "doctorant";
        $validator = isset($node['validator']) ? strval($node['validator']) : 'superviseur';
        // $name = strval($node['taskname']);

        // children from node task in xml file
        $action = $node->action;
        $type = strval($action['type']);
        $actionobject = strval($action->actionObject);

        $description = strval($node->description);

        $name = ucfirst($actionobject);

        $timeout = $node->timeout;
        $previoustaskid = isset($timeout['trigger']) ? strval($timeout['trigger']) : null;
        $timeamount = intval($timeout);
        $timescale = isset($timeout["timescale"]) ? strval($timeout["timescale"]) : "semester";
        $instance = new self($id,$name,$description,$type,self::computeduedate($timeamount,$timescale),$previoustaskid,$stepid);

        return $instance;
    }

    
    /**
     * Summary of saveasmodule
     * @param object $course
     * @param array $steps
     * @param task|null $startingdate
     * @return void
     */
    public function saveasmodule(object $course,array $steps,int $startingdate,?self $previoustask) : void {
        $datamodule = $this->getmoduleinfo();
        $datamodule->duedate = $startingdate + $this->gettimeout();
        $datamodule->gradingduedate = $datamodule->duedate; 
        $datamodule->course = $course->id;
        $datamodule->section = $steps[$this->getstep()]->getsection()->section;
        if (! is_null($this->getprevioustaskid())){
            $datamodule->duedate = $startingdate + $this->createrelativedate($previoustask);
        }
        $this->moduletask = create_module($datamodule);
    }

    /**
     * Summary of addresource
     * @param resource $resource
     * @return void
     */
    public function addresource(resource $resource) : void{
        $this->resource = $resource;
    }
    

    /**
     * Summary of getid : return string identifier of task
     * @return string
     */
    public function getid() : string{
        return $this->id;
    }

    /**
     * Summary of gettype : action type is a member of (submit,defend,attend)
     * @return string
     */
    public function gettype() : string{
        return $this->type;
    }

    /**
     * Summary of getname
     * @return string
     */
    public function getname() : string{
        return $this->name;
    }

    /**
     * Summary of getstep : get the step id
     * @return string
     */
    public function getstep() : string{
        return $this->stepid;
    }
    /**
     * Summary of gettimeout 
     * @return int duetime in format unix timestamp
     */
    public function gettimeout() : int{
        return $this->timeout;
    }

    /**
     * Summary of getprevioustaskid
     * @return string|null
     */
    public function getprevioustaskid() : ?string{
        return $this->previoustaskid;
    }
    /**
     * Summary of getmodule
     * @return object a module from a moodle course
     */
    public function getmodule() : object{
        return $this->moduletask;
    }

    /**
     * Summary of getdescription
     * @return string
     */
    public function getdescription() : string{
        if (is_null($this->resource)){
            return $this->description;
        }
        else{
            return "$this->description <br> $this->resource";
        }
    }

    /**
     * Summary of getmoduleinfo : init all info requires to add a new module row in moodle database
     * @param task $task
     * @return object
     */
    private function getmoduleinfo() : object{
        $datamodule = new stdClass();
        $datamodule->name = strval($this->getname());
        $datamodule->visible = 1;
        $datamodule->introeditor = ['text' => $this->getdescription(),'format' => 1];
        $datamodule->alwaysshowdescription = 1;
        $datamodule->completion = 1;
        $datamodule->modulename = 'assign';
        $datamodule->allowsubmissionsfromdate = 1; 
        $datamodule->sendnotifications = 1;
        $datamodule->sendlatenotifications = 1;
        $datamodule->sendstudentnotifications = 1;
        $datamodule->submissiondrafts = 1;
        $datamodule->requiresubmissionstatement = 0;
        $datamodule->grade = 0;
        $datamodule->completionsubmit = 1;
        $datamodule->cutoffdate = 0;
        $datamodule->teamsubmission = 0;
        $datamodule->requireallteammemberssubmit = 0;
        $datamodule->blindmarking = 0;
        $datamodule->hidegrader = 0;
        $datamodule->revealidentities = 0;
        $datamodule->attemptreopenmethod = 'untilpass';
        $datamodule->maxattempts = -1;
        $datamodule->markingworkflow = 0;
        $datamodule->markingallocation = 0;
        $datamodule->preventsubmissionnotingroup = 0;
        if ($this->gettype() === 'submit'){
            $datamodule->assignsubmission_file_enabled = 1;
            $datamodule->assignsubmission_file_maxfiles = 1;
            $datamodule->assignsubmission_file_maxsizebytes = 104857600;
        }

        return $datamodule;
    }

    /**
     * Summary of createrelativedate : create a relative date from another module
     * @param task $from 
     * @return string
     */
    private function createrelativedate(self $from) : int{
        $this->timeout = $from->gettimeout()+$this->gettimeout();
        return $this->gettimeout();
    }

    /**
     * Summary of computeduedate
     * @param int $timeamount 
     * @param string $timescale part of (semester,year,month,day)
     * @return int unix timestamp due date
     */
    private static function computeduedate(int $timeamount, string $timescale = "semester") : int{
        $from = "1 January 1970";
        if ($timescale === "year"){
            return strtotime("$from + $timeamount year");
        }
        elseif($timescale === "semester"){
            $t = $timeamount * 6;
            return strtotime("$from + $t month");
        }
        elseif($timescale === "month"){
            return strtotime("$from + $timeamount month");
        }
        else{
            return strtotime("$from + $timeamount day");
        }
    }

    /**
     * Summary of frommdlcourse : get modules as tasks from a moodle course
     * @param object $course
     * @return array
     */
    public static function frommdlcourse(object $course) : array{
        global $DB;

        $request = "SELECT * FROM {course_modules} WHERE course=$course->id";
        $modules = $DB->get_records_sql($request);

        $result = array();
        foreach($modules as $module){
            $request = "SELECT * FROM {assign} WHERE id=$module->instance";
            $task = $DB->get_record_sql($request);
            if ($task){
                $newtask = new self($module->id, $task->name, $task->intro, "submit", $task->duedate, null, $module->section);
                $newtask->moduletask = $module; 
                array_push($result, $newtask);
            }
        }
        return $result;
    }

    /**
     * Summary of iscomplete
     * @return bool
     */
    public function iscomplete() : bool{
        global $DB;
        $request = "SELECT * FROM {course_modules_completion} WHERE coursemoduleid=$this->id";
        $completion = $DB->get_record_sql($request);
        if($completion){
            $result = ($completion->completionstate == 1) ? true : false;
        }
        else{
            $result = false;
        }
        return $result;
    }
}