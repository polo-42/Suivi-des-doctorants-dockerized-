<?php
class task{

    private $id;
    private $name;
    private $description;
    private $type;
    private $timeout;
    private $nexttask;
    private $stepid;
    private $moduletask;


    public function __construct(string $id,string $name,string $description = "", string $type, int $timeout, self|null $nexttask, string $stepid){
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->type = $type;
        $this->timeout = $timeout;
        $this->$nexttask = $nexttask;
        $this->stepid = $stepid;
    }
    

     /**
     * Summary of fromnode : create task from a xml node
     * @param SimpleXMLElement $node a node that represent a task
     * @return task
     */
    public static function fromnode(SimpleXMLElement $node,task $nexttask = null) : task{
        // attributes from node task in xml file
        $id = strval($node['taskID']);
        $stepid = strval($node['step']);
        $actor = isset($node['actor']) ? strval($node['actor']) : "doctorant";
        $validator = isset($node['validator']) ? strval($node['validator']) : 'superviseur';
        // $name = strval($node['taskname']);

        // children from node task in xml file
        $action = $node->action;
        $type = strval($action['type']);
        $actionobject = strval($node->actionObject);

        $description = strval($node->description);

        $timeout = $node->timeout;
        $timeout->timescale = ($timeout["timescale"] == "") ? "semester" : strval($node["timescale"]);
        $timeamount = strval($timeout);
        $previoustaskid = strval($node['trigger']);

        $instance = new self($id,$actionobject,$description,$type,$timeamount,null,$stepid);

        return $instance;
    }

    public function saveasmodule(object $course,array $steps) : void {
        $datamodule = $this->getmoduleinfo();
        $datamodule->duedate = $this->getduetime();
        $datamodule->gradingduedate = $datamodule->duedate;  
        $datamodule->course = $course->id;
        $datamodule->section = $steps[$this->getstep()]->getsection()->section;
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
     * Summary of getnext : return next identifier task (which is triggered by this)
     * @return string|null
     */
    public function getnext() : string|null{
        return $this->nexttask;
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
     * Summary of getduetime : 
     * @return int
     */
    public function getduetime() : int{
        return $this->timeout;
    }

    /**
     * Summary of getmoduleinfo : init all info requires to add a new module row in moodle database
     * @param task $task
     * @return object
     */
    private function getmoduleinfo() : object{
        $datamodule = new stdClass();
        $datamodule->modulename = 'assign';
        $datamodule->name = strval($this->getname());
        $datamodule->visible = 1;
        $datamodule->introeditor = ['text' => $datamodule->name,'format' => 1];
        $datamodule->alwaysshowdescription = 1;
        $datamodule->sendnotifications = 1;
        $datamodule->sendlatenotifications = 1;
        $datamodule->sendstudentnotifications = 1;
        $datamodule->submissiondrafts = 1;
        $datamodule->requiresubmissionstatement = 1;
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
        $datamodule->preventsubmissionnotingroup = 0;
        if ($this->gettype() === 'submit'){
            $datamodule->modulename = 'assign';
        }
        elseif ($this->gettype() === 'attend'){
            $datamodule->modulename = 'assign';
        }
        elseif ($this->gettype() === 'defend'){
            $datamodule->modulename = 'assign';
        }
       
        return $datamodule;
    }
}