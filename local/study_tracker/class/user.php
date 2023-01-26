<?php
use PhpOffice\PhpSpreadsheet\Calculation\Exception;

class user{

    private int $id;
    private string $firstname;
    private string $lastname;

    /**
     * Summary of __construct
     * @param int $id
     * @param string $firstname
     * @param string $lastname
     */
    public function __construct(int $id,string $firstname,string $lastname){
        $this->id = $id;
        $this->firstname = $firstname;
        $this->lastname = $lastname;
    }

    /**
     * Summary of fromid : create a user from a moodle userid
     * @param int $userid
     * @throws Exception
     * @return user
     */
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
    
    /**
     * Summary of getfirstname
     * @return string
     */
    public function getfirstname() : string{
        return $this->firstname;
    }

    /**
     * Summary of getlastname
     * @return string
     */
    public function getlastname() : string{
        return $this->lastname;
    }

    /**
     * Summary of getid
     * @return int
     */
    public function getid() : int{
        return $this->id;
    }

    /**
     * Summary of __toString
     * @return string
     */
    public function __toString(){
        return "$this->firstname $this->lastname";
    }

    /**
     * Summary of getsupervisors
     * @return false|array
     */
    public function getsupervisors(){
        global $DB;
        $sql = "SELECT u.id, u.firstname, u.lastname 
                FROM {local_select_supervisor}, {user} as u 
                WHERE id_supervisor=u.id AND id_phd=$this->id";
        $result = $DB->get_records_sql($sql);
        return (empty($result)) ? false : $result;
    }
}