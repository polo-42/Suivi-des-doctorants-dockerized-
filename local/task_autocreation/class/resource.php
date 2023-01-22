<?php

class resource{
    private $name;
    private $url;
    private $taskid;
    public function __construct(string $name,string $url,?string $taskid = null){
        $this->name = $name;
        $this->url = $url;
        $this->taskid = $taskid;
    }

    public static function fromnode(SimpleXMLElement $node) : resource{
        $name = strval($node);
        $url = strval($node['url']);
        $taskid = (isset($node['task'])) ? strval($node['task']) : null;

        $resource = new self($name,$url,$taskid);
        return $resource;
    }

    public function gettaskid() : ?string{
        return $this->taskid;
    }

    public function geturl() : string{
        return $this->url;
    }

    public function getname() : string{
        return $this->name;
    }

    public function __toString(){
        return "<a href=\"$this->url\">$this->name</a>";
    }

    public function saveasmodule(object $course) : void{
        $datamodule = $this->getmoduleinfo();
        $datamodule->course = $course->id;
        $datamodule->section = 0;
        create_module($datamodule);
    }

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