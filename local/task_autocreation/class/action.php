<?php

class action{

    private $type;
    private $object;

    /**
     * Summary of __construct
     * @param string $type
     * @param string $object
     */    
    public function __construct($type,$object){
        $this->type = $type;
        $this->object = $object;
    }
    /**
     * Summary of fromnode
     * @param SimpleXMLElement $node
     * @return action
     */

    public static function fromnode($node){
        $type = strval($node['type']);
        $object = strval($node->actionObject);
        $instance = new self($type, $object);
        return $instance;
    }
}