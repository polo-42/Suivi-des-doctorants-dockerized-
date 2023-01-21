<?php
defined('MOODLE_INTERNAL') || die();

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
    }
    //Le semestre de printemps de l'année courante
    else if (($date >= date('Y-m-d', strtotime("third Monday of February " . strval($currentyear)))) && ($date < date('Y-m-d', strtotime("second Monday of September " . strval($currentyear))))) {
        return 1;
    }
    //Le semestre d'automne de l'année courante
    else if (($date >= date('Y-m-d', strtotime("second Monday of September " . strval($currentyear)))) && ($date < date('Y-m-d', strtotime("third Monday of February " . strval($currentyear + 1))))) {
        return 2;
    } else {
        return -1;
    }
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
 * Calcul du nombre de semestre entre une date A et une date B.
 * 
 *
 * @param DateTime $start_date_unformatted un objet regroupant les informations d'une date. Exemple: Date d'admission
 * @param DateTime $end_date_unformatted un objet regroupant les informations d'une date. Exemple: Due date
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

function add_semesters($start_date_unformatted, $semesters){

    $weight_start = get_weight_semester($start_date_unformatted);
    if ($weight_start == 0 || $weight_start == 2){
        $weight_start = 1;
    } else {
        $weight_start = 0;
    }
    $addSemesterToValue = get_weight_semester($start_date_unformatted) + $semesters;
    $weight_semester = $addSemesterToValue%2; //r
    $year_added = floor($addSemesterToValue/2); //q
    $start_currentyear = intval($start_date_unformatted->format("Y"));
    if($weight_semester==0){
        return date_create("second Sunday of February " . strval($start_currentyear + $year_added));
    } else if($weight_semester==1){
        return date_create("second Sunday of September " . strval($start_currentyear + $year_added));
    } else{
        return false;
    }
    
}

function get_timeline_std()
{
    global $DB, $USER;
    $user_courses = enrol_get_all_users_courses($USER->id);


    $step_tasks = array();
    $doctorate_step_table_id = 10;
    $steps = $DB->get_records_sql("SELECT id, name, duedate, intro FROM {assign} WHERE course=$doctorate_step_table_id");
    foreach($steps as $step) {

        $step_duedate = $step->duedate;
        if(array_key_exists($step_duedate, $step_tasks)) {
            array_push($step_tasks[$step_duedate], $step);
        } else {
            $step_tasks[$step_duedate] = array($step);
        }
    }
    ksort($step_tasks);
    return $step_tasks;

}

/**
 * Récupération des tâches dans un tableau de tâches pour afficher la timeline vertical.
 * 
 *
 * @param int $max_display_tache nombre de lignes maximum à afficher
 * @param DateTime $today un objet regroupant les informations d'une date
 *
 * @return array $timeline_data est un tableau d'objets tâche dont les propriétés sont, fullname due_date et description, des string.
 *
 */

function display_timeline_vr($max_display_tache, $today)
{
    global $DB;
    $timeline_activities = get_timeline_std();
    $timeline_data = array();
    $number = 0;
<<<<<<< local/timeline_std/lib/functions.php

    foreach($timeline_activities as $dd=>$act) {
        foreach($act as $at) {
          $courses = $DB->get_records_sql("SELECT * FROM {course} WHERE id = $at->course");
          foreach ($courses as $cr) {
            $number += 1;

            $ddd = new DateTime("@$dd");
            $interval = date_diff($today, $ddd);

=======
    foreach($timeline_activities as $dd=> $taches) {
        foreach($taches as $tache){
>>>>>>> local/timeline_std/lib/functions.php
            $tache_data = new stdClass();
            $tache_data->fullname = $tache->name;
            $tache_data->description = $tache->intro;
            $step_id = $DB->get_field("course_modules", "id", ["instance"=>$tache->id, "course"=>10]);
            $tache_data->link = "../../mod/assign/view.php?=". strval($step_id);
    
            $due_date_step = $tache->duedate;
            $dd= new DateTime("@$due_date_step");
            $interval = date_diff($today, $dd);
            $number += 1;
    
            $dd_string = '';
<<<<<<< local/timeline_std/lib/functions.php

            $interval_semester = get_number_of_semesters($today, $ddd);

=======
    
            $interval_semester = get_number_of_semesters($today, $dd);
    
>>>>>>> local/timeline_std/lib/functions.php
            //attribution d'un texte pour représenter le nombre de temps entre le rendu et la date actuelle.
            //les string du get_string() sont dans /lang.
            if ($interval->invert == 1) {
                $dd_string = get_string('deadlineover', 'local_timeline_std');
            } else if ($interval_semester > 1) {
                $dd_string = strval($interval_semester) . get_string('semestersdeadline', 'local_timeline_std');
            } else if ($interval_semester == 1) {
                $dd_string = get_string('semesterdeadline', 'local_timeline_std');
            } else if ($interval_semester < 1) {
                if ($interval->m == 0) {
                    if ($interval->d == 0) {
                        $dd_string = get_string('todaydeadline', 'local_timeline_std');
                    } elseif ($interval->d == 1) {
                        $dd_string = get_string('daydeadline', 'local_timeline_std');
                    } elseif ($interval->d <= 6) {
                        $dd_string = strval($interval->d) . get_string('daysdeadline', 'local_timeline_std');
                    } elseif ($interval->d <= 13) {
                        $dd_string = get_string('weekdeadline', 'local_timeline_std');
                    } elseif ($interval->d <= 31) {
                        $dd_string = strval(floor($interval->d / 7)) . get_string('weeksdeadline', 'local_timeline_std');
                    }
                } else if ($interval->m == 1) {
                    $dd_string = get_string('monthdeadline', 'local_timeline_std');
                } else if ($interval->m > 1) {
                    $dd_string = strval($interval->m) . get_string('monthsdeadline', 'local_timeline_std');
                }
            }
    
            $tache_data->due_date = $dd_string;
            
            array_push($timeline_data, $tache_data);
            if ($number == $max_display_tache) {
                break;
            }
        }
        
    }
    return $timeline_data;
}

/**
 * Récupération des tâches dans un tableau de tâches pour afficher la timeline horizontal.
 * Les tâches sont affichées en colonne. On peut afficher maximum 4 colonne par page.
 * 
 *
 * @param int $start le semestre/mois à partir duquel on compte.
 * @param int $end le semestre/mois à partir duquel on arrête de compter. Ceci vaut toujours plus que start, de +4 maximum.
 * @param DateTime $adm_date un objet regroupant les informations de la date d'admission
 * @param bool $isSemester true pour la vue semestrielle, false pour la vue mensuelle.
 *
 * @return Array $array_by_collumn est un tableau de tableau. Chaque array représente une colonne pour l'affichage.
 * Celle-ci est un array d'objets tâche dont les propriétés sont, fullname due_date, link, description, et due_date.
 * Cette manière de faire est nécessaire pour le template mustache.
 * 
 * Exemple: ( 
 *	[1] => Array (
 *		[0] => stdClass Object (
 *			[fullname] => Rapport annuel
 *			[description] => Remettre son rapport
 *          [link] => ../../course/view.php?id=3
 *			[due_date] => 1 )
 *		[1] => stdClass Object (
 *			[fullname] => Choix d'un directeur de thèse
 *			[description] => Remettre le nom du directeur de thèse
 *			[due_date] => 1 )
 *	)
 *	[2] => Array (
 *	
 *	)
 *	[3] => Array (
 *		[0] => stdClass Object (
 *			[fullname] => Sujet de thèse
 *			[description] => Remise du sujet
 *          [link] => ../../course/view.php?id=4
 *			[due_date] => 3 )
 *		[1] => stdClass Object (
 *			[fullname] => Rapport annuel
 *			[description] => Remettre son rapport
 *          [link] => ../../course/view.php?id=5
 *			[due_date] => 3 )
 *	)
 *	[4] => Array ( )
 *	)
 *
 */

function display_timeline_hr($start, $end, $adm_date, $isSemester)
{
    global $DB;

    $timeline_activities = get_timeline_std();
    $timeline_data = array();
    $number = 0;
    $initial_due_date = $start; // variable d'itération
    $array_by_collumn = []; // tableau général à retourner
    $has_taches = false;

    foreach ($timeline_activities as $dd => $act) {
        $number += 1;

        $dd = new DateTime("@$dd");

        if ($isSemester) {
            $interval = get_number_of_semesters($adm_date, $dd);
        } else {
            $unformatted_interval = date_diff($adm_date, $dd);
            $interval = $unformatted_interval->m + ($unformatted_interval->y * 12);
        }

        $number2 = 0;
        foreach ($act as $at) {
            $number2 += 1;
            $number3 = 0;
                $number3 += 1;
                $tache_data = new stdClass();
                $tache_data->fullname = $at->name;
                $step_id = $DB->get_field("course_modules", "id", ["instance"=>$at->id, "course"=>10]);
                $tache_data->link = "../../mod/assign/view.php?id=". strval($step_id);
                $tache_data->description = $at->intro;
                $tache_data->due_date = $interval;

                // on ne récupère pas les tâches dont le délai est déjà passé en fonction du semestre de départ $start
                if ($interval >= $start) {

                    // on itère pour trouver le semestre de la tâche à faire
                    while ($interval != $initial_due_date) {

                        // si on a déjà rempli toutes les colonnes
                        if ($initial_due_date > $end) {
                            break 3;
                        }
                        // pendant cette recherche on remplit des tableaux vides
                        // dans le tableau général pour représenter les colonnes vides
                        $timeline_class_data = new stdClass();
                        $timeline_class_data->taches = $timeline_data;
                        $array_by_collumn[$initial_due_date - $start] = $timeline_class_data;
                        $timeline_data = array();
                        $initial_due_date += 1;
                    }

                    // dès qu'on a trouvé, on met la tache dans un tableau de taches
                    $has_taches = true;
                    array_push($timeline_data, $tache_data);
                    // à la prochaine itération ce tableau de tache sera intégré au tableau général
            }
        }

        //$ordrered_timeline_data[strval($interval)." semestre"] = $timeline_data;

        //[objet1, objet2, ...]
    }
    if ($has_taches) {

        // cette boucle est là dans le cas où on arrive au bout des tâches du doctorant et qu'on a pas
        // intégré le dernier tableau de taches dans le tableau général car on aurait pas fini d'itérer
        while ($initial_due_date <= $end) {
            $timeline_class_data = new stdClass();
            $timeline_class_data->taches = $timeline_data;
            $array_by_collumn[$initial_due_date - $start] = $timeline_class_data;
            $timeline_data = array();
            $initial_due_date += 1;
        }

        return $array_by_collumn;
    } else {
        //affichage du cas où on a aucune tâches à afficher
        $timeline_data = array();
        $tache_data = new stdClass();
        $tache_data->fullname = get_string('refresh', 'local_timeline_std');
        $tache_data->no_data = get_string('nodata', 'local_timeline_std');
        array_push($timeline_data, $tache_data);
        $timeline_class_data = new stdClass();
        $timeline_class_data->taches = $timeline_data;
        $array_by_collumn = [];
        $array_by_collumn[0] = $timeline_class_data;
        return $array_by_collumn;
    }
}
