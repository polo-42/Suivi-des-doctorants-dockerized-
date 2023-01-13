<?php

class step{

    private $id;
    private $name;

    /**
     * Summary of __construct
     * @param string $id
     * @param string $name
     */
    public function __construct(string $id,string $name){
        $this->id = $id;
        $this->name = $name;
    }
    /**
     * Summary of fromnode
     * @param SimpleXMLElement $node
     * @return step
     */
    public static function fromnode(SimpleXMLElement $node) : step{
        $id = strval($node['stepID']);
        $name = strval($node);
        return new self($id,$name);
    }

    /**
     * 
     * 
     */
    public function getName() : string{
        return $this->name;
    }
    /**
     * 
     */
    public function getId() : string{
        return $this->id;
    }
}