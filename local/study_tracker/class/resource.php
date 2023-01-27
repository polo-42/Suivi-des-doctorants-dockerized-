<?php
class resource{
    private string $name;
    private string $url;
    private ?string $taskid;

    /**
     * Summary of __construct : student program as a set of tasks and steps
     * @param string $name
     * @param string $url
     * @param ?string $taskid
     */
    public function __construct(string $name,string $url,?string $taskid = null){
        $this->name = $name;
        $this->url = $url;
        $this->taskid = $taskid;
    }

    /**
     * Summary of fromnode : get resource object from xml representation of a resource
     * @param SimpleXMLElement $node
     * @return resource
     */
    public static function fromnode(SimpleXMLElement $node) : self{
        $name = strval($node);
        $url = strval($node['url']);
        $taskid = (isset($node['task'])) ? strval($node['task']) : null;

        $resource = new self($name,$url,$taskid);
        return $resource;
    }

    /**
     * Summary of gettaskid
     * @return string|null
     */
    public function gettaskid() : ?string{
        return $this->taskid;
    }

    /**
     * Summary of geturl
     * @return string
     */
    public function geturl() : string{
        return $this->url;
    }

    /**
     * Summary of getname
     * @return string
     */
    public function getname() : string{
        return $this->name;
    }

    /**
     * Summary of __toString
     * @return string
     */
    public function __toString(){
        return "<a href=\"$this->url\">$this->name</a>";
    }

    /**
     * Summary of saveasmodule : save the resource in a moodle course
     * @param object $course the moodle course which in the resource is saved as module
     * @return void
     */
    public function saveasmodule(object $course) : void{
        $datamodule = $this->getmoduleinfo();
        $datamodule->course = $course->id;
        $datamodule->section = 0;
        create_module($datamodule);
    }

    /**
     * Summary of getmoduleinfo
     * @return object
     */
    private function getmoduleinfo() : object{
        $datamodule = new stdClass();
        $datamodule->name = strval($this->getname());
        $datamodule->externalurl = $this->geturl();
        $datamodule->modulename = 'url';
        $datamodule->visible = 1;
        $datamodule->introeditor = ['text' => "Un lien vers : ".$this->getname(),'format' => 1];
        $datamodule->alwaysshowdescription = 1;

        return $datamodule;
    }
}