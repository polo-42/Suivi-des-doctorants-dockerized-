<?php
use PhpOffice\PhpSpreadsheet\Calculation\Exception;

class user{

    private $id;
    private $firstname;
    private $lastname;

    public function __construct(int $id,string $firstname,string $lastname){
        $this->id = $id;
        $this->firstname = $firstname;
        $this->lastname = $lastname;
    }

    public static function fromid(int $userid) : self{
        global $DB;
        $request = "SELECT * FROM {user} WHERE id=$userid";
        $dbresult = $DB->get_record_sql($request);
        if ($dbresult){
            $firstname = $dbresult->firstname;
            $lastname = $dbresult->lastname;
            $user = new self($userid, $firstname, $lastname);
            return $user;
        }
        else{
            throw new Exception("No user with this id in database");
        }
    }

    public function getfirstname() : string{
        return $this->firstname;
    }

    public function getlastname() : string{
        return $this->lastname;
    }

    public function getid() : int{
        return $this->id;
    }

    public function __toString(){
        return "$this->firstname $this->lastname";
    }

    public function getsupervisors(){
        global $DB;
        $sql = "SELECT u.id, u.firstname, u.lastname 
                FROM {local_select_supervisor}, {user} as u 
                WHERE id_supervisor=u.id AND id_phd=$this->id";
        $result = $DB->get_records_sql($sql);
        return (empty($result)) ? false : $result;
    }
}