<?php
class action{

    private $type;
    private $object;

    /**
     * Summary of __construct
     * @param string $type
     * @param string $object
     */    
    public function __construct(string $type,string $object){
        $this->type = $type;
        $this->object = $object;
    }
    /**
     * Summary of fromnode
     * @param SimpleXMLElement $node
     * @return action
     */
    public static function fromnode(SimpleXMLElement $node) : action{
        $type = strval($node['type']);
        $object = strval($node->actionObject);
        $instance = new self($type, $object);
        return $instance;
    }

    public function __toString(){
        return get_string($this->type) . " " . $this->object;
    }

    public function gettype() : string{
        return $this->type;
    }
}