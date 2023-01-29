<?php
class step{

    private string $id;
    private string $name;
    private object $sectionstep;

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
        $name = ucfirst(strval($node));
        return new self($id,$name);
    }

    /**
     * Summary of saveassection : save a step as a section in a moodle course
     * @param object $course
     * @return void
     */
    public function saveassection(object $course) : void{
        $datastep = new stdClass();
        $datastep->name = $this->getname();
        $section = course_create_section($course);
        course_update_section($course, $section, $datastep);
        $this->sectionstep = $section;
    }

    /**
     * Summary of getname
     * @return string
     */
      public function getname() : string{
        return $this->name;
    }

    /**
     * Summary of getid
     * @return string
     */
    public function getid() : string{
        return $this->id;
    }

    /**
     * Summary of getsection 
     * @return object a section for a moodle course
     */
    public function getsection() : object{
        return $this->sectionstep;
    }

    /**
     * Summary of frommdlcourse : get all the sections as steps
     * @param object $course
     * @return array
     */
    public static function frommdlcourse(object $course) : array{
        global $DB;

        $request = "SELECT * FROM {course_sections} WHERE course=$course->id";
        $sections = $DB->get_records_sql($request);

        $result = array();
        foreach($sections as $section){
            $stepname = (!is_null($section->name)) ? $section->name : "resources";
            $newstep = new self($section->id,$stepname);
            $newstep->sectionstep = $section;
            array_push($result, $newstep);
        }
        
        return $result;
    }
}