<?php

class template{

    private array $data; 

    /**
     * Summary of __construct
     * @param array $data array<templatename, templatedata>
     */
    public function __construct(array $data){
        $this->data = $data;
    }

    /**
     * Summary of render : render the templates which are previously initialized in data
     * @return array
     */
    public function render() : array{
        global $OUTPUT;
        $result = array();
        $result[] = $OUTPUT->render_from_template("local_study_tracker/timelinestyle", null);
        foreach($this->data as $templatename => $templatedata){
            $result[] = $OUTPUT->render_from_template("local_study_tracker/$templatename",$templatedata);
        }
        return $result;
    }

    /**
     * Summary of gettimelinestudent : put together horizontal timeline and vertical timeline from a program
     * @param program $program
     * @param bool $issemesterview
     * @param ?int $maxtasks
     * @return object
     */
    public static function gettimelinestudent(program $program, bool $issemesterview, int $maxtasks = 20){
        $timelinedata = self::gettimelinehr($program,$issemesterview);
        $timelinedata->datavr = self::gettimelinevr($program, $maxtasks)->data;
        return $timelinedata;
    }

    /**
     * Summary of gettimelinelist : adds as many horizontal timelines as there are students
     * @param array $students
     * @return object
     */
    public static function gettimelinelist(array $students) : object{
        global $DB, $PAGE, $CFG;
        require_once("$CFG->libdir/outputcomponents.php");
        
        $data = new stdClass();
        $data->data = array();
        foreach ($students as $student) {
            $student->id = (isset($student->id_phd)) ? $student->id_phd : $student->userid;
            $program = program::frommdlcourse($student);
            if ($program){
                $timeline = template::gettimelinehr($program);
                $std = $DB->get_record('user',array('id'=>$student->id));
                $std_picture = new user_picture($std);
                $timeline->picurl = $std_picture->get_url($PAGE);
                $timeline->id = strval(rand(0,getrandmax()));
                $data->data[] = $timeline;
            }
        }
        return $data;
    }

    /**
     * Summary of gettimelinelists : adds as many horizontal timelines as there are students in a the faculties
     * @param array $faculties name of the faculties
     * @return object
     */
    public static function gettimelinelists(array $faculties) : object{
        global $DB;
        
        $timelinedata = new stdClass();
        $timelinedata->data = array();

        foreach($faculties as $faculty){
            $request = "SELECT * FROM {user_info_data} WHERE data='$faculty'";
            $students = array_filter($DB->get_records_sql($request), function ($student){
                global $DB;
                $request = "SELECT * FROM {user_info_data} WHERE data='doctorant' AND userid='$student->userid'";
                return ($DB->get_record_sql($request)) ? true : false;
            });

            $timelinelist = template::gettimelinelist($students);
            $randid = rand(0, getrandmax());
            $timelinelist->id = "fac$randid";
            $timelinelist->name = $faculty;
            array_push($timelinedata->data, $timelinelist);
        }   
        return $timelinedata;
    }

    /**
     * Summary of gettimelinehrstr
     * @param bool $issemesterview
     * @return object
     */
    private static function gettimelinehrstr(bool $issemesterview) : object{
        $vue = new stdClass();
        $vue->goback=get_string('goback', 'local_study_tracker');
        $vue->monthviewshort=get_string('monthviewshort', 'local_study_tracker');
        $vue->semesterviewshort=get_string('semesterviewshort', 'local_study_tracker');
        $vue->isSemesterView=$issemesterview;
        if($issemesterview){
            $vue->view=get_string('semesterview', 'local_study_tracker');
            $vue->name=get_string('semester', 'local_study_tracker');
        }
        else{
            $vue->view=get_string('monthview', 'local_study_tracker');
            $vue->name=get_string('month', 'local_study_tracker');
        }
        return $vue;
    }

    /**
     * Summary of gettimelinehr
     * @param program $program
     * @param bool $issemesterview
     * @return object
     */
    private static function gettimelinehr(program $program, bool $issemesterview = true) : object{
        $timelinedata = $issemesterview ? array_fill_keys(range(1, 10), array()) : array_fill_keys(range(1,60), array());
        $rawtimelinedata = $program->gettimelinedata();

        foreach ($rawtimelinedata as $taskdata){
            $taskdata->timeamount = (! $issemesterview) ? $taskdata->remainingmonths : $taskdata->remainingsemesters;
            array_push($timelinedata[$taskdata->timeamount-1],$taskdata);
        }
        ksort($timelinedata);

        $result = new stdClass();
        $result->data = array();
        $result->issemesterview = $issemesterview;
        $result->title = self::gettimelinehrstr($issemesterview);
        $result->student = $program->gettimelinestudent();
        $result->programisuptodate = true;
        $currentsemester = semester::getsemesters($program->getstartingdate(), time())+1;
        foreach($timelinedata as $timeamount => $tasks){
            $newdata = new stdClass();
            $newdata->name = ($issemesterview) ? "Semestre $timeamount" : "Mois $timeamount";
            $newdata->iscurrentsemester = ($issemesterview && ($currentsemester == $timeamount)) ? true : false;
            $newdata->tasks = $tasks;
            if($tasks){
                foreach($tasks as $task){
                    if (!$task->isuptodate) $result->programisuptodate = false;
                }
            }
            array_push($result->data,$newdata);
        }
        return $result;
    }

    /**
     * Summary of gettimelinevr
     * @param program $program
     * @param int $maxtasks
     * @return object
     */
    private static function gettimelinevr(program $program, int $maxtasks = 20): object
    {
        $timelinedata = $program->gettimelinedata();

        foreach ($timelinedata as $taskdata) {
            $interval = $taskdata->interval;
            // attribution d'un texte pour représenter le nombre de temps entre le rendu et la date actuelle.
            if ($interval->invert == 1)
                $taskdata->displaymsg = get_string('deadlineover', 'local_study_tracker');
            elseif ($taskdata->remainingsemesters > 1)
                $taskdata->displaymsg = strval($taskdata->remainingsemesters) . get_string('semestersdeadline', 'local_study_tracker');
            elseif ($taskdata->remainingsemesters == 1)
                $taskdata->displaymsg = get_string('semesterdeadline', 'local_study_tracker');
            elseif ($taskdata->remainingsemesters < 1) {
                if ($interval->m == 0) {
                    if ($interval->d == 0)
                        $taskdata->displaymsg = get_string('todaydeadline', 'local_study_tracker');
                    elseif ($interval->d == 1)
                        $taskdata->displaymsg = get_string('daydeadline', 'local_study_tracker');
                    elseif ($interval->d <= 6)
                        $taskdata->displaymsg = strval($interval->d) . get_string('daysdeadline', 'local_study_tracker');
                    elseif ($interval->d <= 13)
                        $taskdata->displaymsg = get_string('weekdeadline', 'local_study_tracker');
                    elseif ($interval->d <= 31)
                        $taskdata->displaymsg = strval(floor($interval->d / 7)) . get_string('weeksdeadline', 'local_study_tracker');
                } elseif ($interval->m == 1)
                    $taskdata->displaymsg = get_string('monthdeadline', 'local_study_tracker');
                elseif ($interval->m > 1)
                    $taskdata->displaymsg = strval($interval->m) . get_string('monthsdeadline', 'local_study_tracker');
            }
        }

        usort($timelinedata, function ($task1, $task2) {
            if ($task1->remainingsemesters == $task2->remainingsemesters)
                return 0;
            elseif ($task1->remainingsemesters < $task2->remainingsemesters)
                return -1;
            else
                return 1;
        });

        $result = new stdClass();
        $result->data = array_slice($timelinedata, 0, $maxtasks);
        return $result;
    }
}