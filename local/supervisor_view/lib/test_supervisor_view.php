<?php

/**
 * Cette fonction permet de tester la vue superviseur pour le cas où l'étudiant ne serait pas
 * à jour sur ces tâches.
 */
function test_supervisor_view()
{
    global $DB;
    $course_id = 5;
    $std_id = 2;
    $date = date_create("09/12/2000"); // MM/DD/YYYY
    $new_duedate = date_timestamp_get($date);
    $update_duedate = "UPDATE {assign} SET duedate=$new_duedate WHERE id=3";
    $DB->execute($update_duedate);
    $task_remise_manuscrit = $DB->get_records_sql("SELECT * FROM {assign} WHERE course=$course_id");
    $task_object = new stdClass();
    $task_object->duedate = "";
    $task_object->step_name = "";
    $task_object->submission_date = "";
    $task_object->color = "#42f560"; // l'étudiant est à jour
    $task_object->isUpToDate = true;

    foreach ($task_remise_manuscrit as $trm) {
        $task_object->duedate = $trm->duedate;
        $task_object->step_name = $trm->name;
        $task_completion_sql = "SELECT completionstate, timemodified
                                FROM {course_modules_completion} as cmp, {course_modules} as cm
                                WHERE cmp.id=1 AND cm.id=cmp.coursemoduleid AND userid=$std_id";
        $task_completion = $DB->get_records_sql($task_completion_sql);
        foreach ($task_completion as $tsk_cmp) {
            if ($tsk_cmp->completionstate == 0){
                $task_object->color = '#f54242'; // L'étudiant n'est pas à jour.
                $task_object->isUpToDate = false;
            }
            else {
                $submission_date = $tsk_cmp->timemodified;
                $task_object->submission_date = userdate($submission_date);
                if ($submission_date > $task_object->duedate) {
                    $task_object->color = '#f54242'; // Il a effectué la tâche tardivement.
                    $task_object->isUpToDate = false;
                }
            }
        }
    }

    $task_object->duedate = userdate($task_object->duedate);

    return $task_object;

}
