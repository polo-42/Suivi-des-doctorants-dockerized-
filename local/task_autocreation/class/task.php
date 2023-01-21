<?php
require_once("$CFG->dirroot/availability/classes/tree.php");
require_once("$CFG->dirroot/availability/condition/relativedate/classes/condition.php");

class task{
    private $id;
    private $name;
    private $description;
    private $type;
    private $timeout;
    private $previoustaskid;
    private $stepid;
    private $moduletask;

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
    }
    

    /**
     * Summary of fromnode : create task from a xml node
     * @param SimpleXMLElement $node a node that represent a task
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
        $description = strval($action->description);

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
     * @param task|null $from
     * @return void
     */
    public function saveasmodule(object $course,array $steps,int $from,?self $previoustask) : void {
        $datamodule = $this->getmoduleinfo();
        $datamodule->allowsubmissionsfromdate = $from;
        $datamodule->duedate = $this->gettimeout()+$from-time(); // FIX : better managment of timeout
        $datamodule->gradingduedate = $datamodule->duedate;  
        $datamodule->course = $course->id;
        $datamodule->section = $steps[$this->getstep()]->getsection()->section;
        if (! is_null($this->getprevioustaskid())){
            $datamodule->availability = $this->createrelativedate($previoustask);
        }
        $this->moduletask = create_module($datamodule);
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
        return $this->description;
    }

    /**
     * Summary of getmoduleinfo : init all info requires to add a new module row in moodle database
     * @param task $task
     * @return object
     */
    private function getmoduleinfo() : object{
        $datamodule = new stdClass();
        if ($this->gettype() === 'submit'){
            $datamodule->modulename = 'assign';
        }
        elseif ($this->gettype() === 'attend'){
            $datamodule->modulename = 'assign';
        }
        elseif ($this->gettype() === 'defend'){
            $datamodule->modulename = 'assign';
        }
        $datamodule->name = strval($this->getname());
        $datamodule->visible = 1;
        $datamodule->introeditor = ['text' => $this->getdescription(),'format' => 1];
        $datamodule->alwaysshowdescription = 1;
        $datamodule->sendnotifications = 1;
        $datamodule->sendlatenotifications = 1;
        $datamodule->sendstudentnotifications = 1;
        $datamodule->submissiondrafts = 1;
        $datamodule->requiresubmissionstatement = 1;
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
        $datamodule->assignsubmission_file_enabled = 1;
        $datamodule->assignsubmission_file_maxfiles = 1;
        $datamodule->assignsubmission_file_maxsizebytes = 104857600;
        $datamodule->completion = 1;

        return $datamodule;
    }

    /**
     * Summary of createrelativedate : create a relative availability from another module
     * @param task $from 
     * @return string
     */
    private function createrelativedate(self $from) : string{
        $restriction = [(object)[
            "type" => "relativedate",
            "n" => 0,
            "d" => 0,
            "s" => 7,
            "m" => $from->getmodule()->coursemodule
        ]];
        $restriction = \core_availability\tree::get_root_json($restriction); 
        return json_encode($restriction);
    }

    /**
     * Summary of computeduedate
     * @param int $timeamount 
     * @param string $timescale part of (semester,year,month,day)
     * @return int unix timestamp due date
     */
    private static function computeduedate(int $timeamount, string $timescale = "semester") : int{
        if ($timescale === "year"){
            return strtotime("+ $timeamount year");
        }
        elseif($timescale === "semester"){
            $t = $timeamount * 6;
            return strtotime("+ $t month");
        }
        elseif($timescale === "month"){
            return strtotime("+ $timeamount month");
        }
        else{
            return strtotime("+ $timeamount day");
        }
    }
}