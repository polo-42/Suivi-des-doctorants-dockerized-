<?php
global $CFG;
defined('MOODLE_INTERNAL') || die();


/**
 * @param string $supervisor_id , l'identifiant du superviseur
 * @return array, représentant l'ensemble des étudiants suivis par le superviseur identifié par le paramètre fournit entrée.
 **/
function get_supervisor_students($supervisor_id)
{
    global $DB;
    $sql = "SELECT u.id, u.firstname, u.lastname 
            FROM {local_select_supervisor}, {user} as u 
            WHERE id_phd=u.id AND id_supervisor=$supervisor_id";
    $students = $DB->get_records_sql($sql);
    return $students;
}


/**
 * @param string $std_id , l'identifiant de l'étudiant
 * @return array, l'ensemble des tâches à effectuer par l'étudiant dans étape
 * y compris les informations sur les délais des tâches.
 *
 * Url pour l'achèvement d'une activité : https://help.totaralearning.com/display/DEV/Completion
 * IMPORTANT : Une fois que l'utilisateur a terminé l'activité, les paramètres sont verrouillés et ne peuvent être modifiés que si toutes les données d'achèvement existantes sont supprimées.
 * Les données utilisateur sont stockées dans la table "course_modules_completion" pour l'achèvement d'une activité. Voir aussi la table assign_submission pour le status des activités
 */
function get_timeline_std($std_id)
{

    global $DB;
    $tasks = array();

    $doctorate_step_table_id = 0;
    $doctorant_study_programs = array_values(enrol_get_all_users_courses($std_id));
    foreach ($doctorant_study_programs as $doctorant_study_program) {
        if ($doctorant_study_program->id == 10) {
            $doctorate_step_table_id = 10;
        }
    }

    // On parcours toutes les étapes
    $sql_steps = "SELECT id, name, intro, duedate FROM {assign} WHERE course=$doctorate_step_table_id";
    $steps = $DB->get_records_sql($sql_steps);
    foreach ($steps as $step) {
        $step_duedate = $step->duedate;
        $task_object = new stdClass();
        $task_object->step_name = $step->name;
        $task_object->description = $step->intro;
        $task_object->duedate = userdate($step_duedate);
        $step_id_for_link = $DB->get_field("course_modules", "id", ["instance" => $step->id, "course" => $doctorate_step_table_id]);
        $task_object->link = "../../mod/assign/view.php?=" . $step_id_for_link;
        $task_object->color = null;
        $task_completion_sql = "SELECT completionstate, timemodified
                                FROM {course_modules_completion} as cmp, {course_modules} as cm
                                WHERE instance=$step->id AND cm.id=coursemoduleid AND userid=$std_id
                                AND course=$doctorate_step_table_id";
        $task_completion = $DB->get_records_sql($task_completion_sql);
        if (empty($task_completion)) {
            $remaining_time = $step_duedate - time(); // On calcule le nombre de temps qu'il reste à l'étudiant pour effectuer la tâche.
            if ($remaining_time <= 0) $task_object->color = '#f54242'; // L'étudiant n'est pas à jour sur l'achèvement de la tâche.
            else $task_object->color = '#42f560'; // L'étudiant est à jour sur l'achèvement de la tâche. Il lui reste encore du temps
        } else {
            // On vérifie l'état de complétude de la tâche
            foreach ($task_completion as $task_comp) {
                if ($task_comp->completionstate == 0) $task_object->color = '#f54242';
                else {
                    $submission_date = $task_comp->timemodified;
                    if ($submission_date > $step_duedate) $task_object->color = '#f54242'; // l'étudiant a effectué la tâche tardivement
                    else $task_object->color = '#42f560'; // il reste du temps à l'étudiant pour effectuer la tâche
                }
            }
        }
        // On détermine dans quel semestre la tâche se trouve
        $step_duedate = new DateTime("@$step_duedate");
        $admission_date = profile_user_record($std_id)->admdate;
        $admission_date = new DateTime("@$admission_date");
        $task_object->semester = get_number_of_semesters($admission_date, $step_duedate);


        if (!array_key_exists($task_object->semester, $tasks)) {
            $task_object_class = new stdClass();
            $task_object_class->all_values = array($task_object);
            $tasks[$task_object->semester] = $task_object_class;
        } else {
            $taskObject = $tasks[$task_object->semester];
            $taskObject->all_values[] = $task_object;
            $tasks[$task_object->semester] = $taskObject;
        }
    }
    ksort($tasks);
    return $tasks;

}

/**
 * Calcul du nombre de semestre entre une date A et une date B.
 *
 *
 * @param DateTime $start_date_unformatted un objet regroupant les informations d'une date
 * @param DateTime $end_date_unformatted un objet regroupant les informations d'une date
 *
 * @return int
 *
 */

function get_number_of_semesters($start_date_unformatted, $end_date_unformatted)
{
    //Récupération de l'année d'une date
    $start_currentyear = intval($start_date_unformatted->format("Y"));
    $end_currentyear = intval($end_date_unformatted->format("Y"));

    return ($end_currentyear - $start_currentyear) * 2 + balance_semester($start_date_unformatted, $end_date_unformatted);
}

/**
 * Comparaison du type de semestre d'une date A et une date B. Contribue au calcul du nombre de semestre entre ces deux dates.
 *
 * Cette fonction est utilisée dans get_number_of_semesters().
 *
 * @param DateTime $start un objet regroupant les informations d'une date
 * @param DateTime $end un objet regroupant les informations d'une date
 *
 * @return int
 *
 */

function balance_semester($start, $end)
{
    $weight_start = get_weight_semester($start);
    $weight_end = get_weight_semester($end);

    if (($weight_start != -1) && ($weight_end != -1)) {
        return get_weight_semester($end) - get_weight_semester($start);
    } else {
        return 0;
    }

}

/**
 * Identification du semestre selon une date donnée. Il y a trois types de semestres que nous pouvons identifier durant l'année de la date donnée.
 *  1. Le semestre d'automne de l'année courante - 1,
 *  2. Le semestre de printemps de l'année courante,
 *  3. Le semestre d'automne de l'année courante.
 *
 * Exemples:
 *  - La date 24/01/2023 se situe au semestre d'automne 2022 (équivaut au semestre d'automne de l'année courante - 1)
 *  - La date 31/5/2023 se situe au semestre de printemps 2023 (équivaut au semestre de printemps de l'année courante)
 *  - La date 21/12/2023 se situe au semestre d'automne 2023 (équivaut au semestre d'automne de l'année courante)
 *
 * Cette fonction est utilisée dans balance_semester().
 *
 * @param DateTime $unformatted_date un objet regroupant les informations d'une date
 *
 * @return int 0 pour type 1, 1 pour type 2 et 2 pour type 3.
 *
 */

function get_weight_semester($unformatted_date)
{
    //Récupération de l'année d'une date
    $currentyear = intval($unformatted_date->format("Y"));

    //formatage de la date pour la comparasion des périodes
    $date = $unformatted_date->format('Y-m-d');

    //Le semestre d'automne de l'année courante - 1
    if (($date > date('Y-m-d', strtotime("second Monday of September " . strval($currentyear - 1)))) && ($date < date('Y-m-d', strtotime("third Monday of February " . strval($currentyear))))) {
        return 0;
    } //Le semestre de printemps de l'année courante
    else if (($date >= date('Y-m-d', strtotime("third Monday of February " . strval($currentyear)))) && ($date < date('Y-m-d', strtotime("second Monday of September " . strval($currentyear))))) {
        return 1;
    } //Le semestre d'automne de l'année courante
    else if (($date >= date('Y-m-d', strtotime("second Monday of September " . strval($currentyear)))) && ($date < date('Y-m-d', strtotime("third Monday of February " . strval($currentyear + 1))))) {
        return 2;
    } else {
        return -1;
    }
}
function get_student_from_faculty($faculty_name)
{
    global $DB;
    $userOf_faculty_id = array();
    $doctorants_from_faculty = array();
    $sql = "SELECT userid, fieldid, data
            FROM  {user_info_data}
            WHERE data='$faculty_name'
            ";

    $user_info_data = $DB->get_recordset_sql($sql);
    foreach ($user_info_data as $usinfd) {
        // On ajoute tous les utilisateurs qui sont affiliés à la faculté correspondate
        if(!in_array($usinfd->userid, $userOf_faculty_id)) $userOf_faculty_id[] = $usinfd->userid;
    }

    foreach($userOf_faculty_id as $userid) {
        $sql = "SELECT u.id, firstname, lastname 
                FROM {user} as u, {user_info_data}
                WHERE u.id=$userid AND data='doctorant' AND userid=$userid";
        $user_info = $DB->get_records_sql($sql);
        if(!empty($user_info)) {
            $doctorant = new stdClass();
            foreach($user_info as $uf) {
                $doctorant->id = $uf->id;
                $doctorant->firstname = $uf->firstname;
                $doctorant->lastname = $uf->lastname;
            }
            $doctorants_from_faculty[] = $doctorant;
        }
    }

    return $doctorants_from_faculty;

}

function isUpToDate($semesterWithTaskObject)
{
    $semesters_notUpToDate = array();
    foreach ($semesterWithTaskObject as $semester => $tskObj) {
        $taskObjectValueWithAllValues = $tskObj->all_values;
        foreach ($taskObjectValueWithAllValues as $tskWall_values) {
            if ($tskWall_values->color == "#f54242") {
                $semester_object = new stdClass();
                $semester_object->nbr = $semester;
                $semesters_notUpToDate[] = $semester_object;
            }
        }
    }
    return $semesters_notUpToDate;
}


