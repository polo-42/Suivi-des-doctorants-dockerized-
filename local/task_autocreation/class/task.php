<?php
require_once('./class/action.php');
require_once('./class/timeout.php');
require_once('./class/graphelement.php');
class task implements graphelement{

    private $id;
    private $actor;
    private $validator;
    private $stepid;
    private $action;
    private $timeout;

    /**
     * Summary of __construct
     * @param string $id
     * @param string $stepid
     * @param action $action
     * @param timeout $timeout
     * @param string $actor
     * @param string $validator
     */
    public function __construct(string $id,string $stepid,action $action,timeout $timeout,string $actor = "doctorant",string $validator = "superviseur"){
        $this->id = $id;
        $this->stepid = $stepid;
        $this->actor = $actor;
        $this->validator = $validator;
        $this->action = $action;
        $this->timeout = $timeout;
    }
    
    /**
     * Summary of fromarray
     * @param array $data
     * @return task
     */
    public static function fromarray(array $data) : task{
        $actor = isset($data['actor']) ? $data['actor'] : "doctorant";
        $validator = isset($data['validator']) ? $data['validator'] : "superviseur";
        $instance = new self($data['id'],$data['stepid'],$actor,$validator);
        return $instance;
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

        // children from node task in xml file
        $action = action::fromnode($node->action);
        $timeout = timeout::fromnode($node->timeout);

        $instance = new self($id,$stepid,$action,$timeout,$actor,$validator);

        return $instance;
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
        return $this->timeout->getnexttaskornull();
    }
    public function gettype() : string{
        return $this->action->gettype();
    }

    public function getaction(){
        return $this->action;
    }

    public function getstep(){
        return $this->stepid;
    }
}