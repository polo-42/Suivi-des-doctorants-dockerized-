<?php
require_once('./class/action.php');
require_once('./class/timeout.php');
class task{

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
     * @param string $actor
     * @param string $validator
     */
    public function __construct($id,$stepid,$action,$timeout,$actor = "doctorant",$validator = "superviseur"){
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
    public static function fromarray($data){
        $actor = isset($data['actor']) ? $data['actor'] : "doctorant";
        $validator = isset($data['validator']) ? $data['validator'] : 'superviseur';
        $instance = new self($data['id'],$data['stepid'],$actor,$validator);
        return $instance;
    }

     /**
     * Summary of fromnode
     * @param SimpleXMLElement $node a node that represent a task
     * @return task
     */
    public static function fromnode($node){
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
}