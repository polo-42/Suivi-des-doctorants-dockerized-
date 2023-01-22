<?php
global $CFG;
require_once 'local/task_autocreation/class/program.php';
require_once 'local/task_autocreation/class/task.php';
require_once 'local/task_autocreation/class/step.php';

class autocreation_test extends \advanced_testcase{
    public function test_computeduedate(): void {
        $this->assertEquals(strtotime("+48 month"), task::computeduedate(8));
        $this->assertEquals(strtotime("+3 year"), task::computeduedate(3, "year"));
        $this->assertEquals(strtotime("+1 month"), task::computeduedate(1, "month"));
        $this->assertEquals(strtotime("+5 day"), task::computeduedate(5, "day"));
    }

    public function test_XMLextraction(): void {
        $this->assertEquals(
            new program(
                "Exemple de programme doctoral", 
                [
                    new task(
                        "task1", 
                        "Rapport de thèse", 
                        "Le doctorant doit soumettre son rapport de thèse en fin de doctorat.", 
                        "submit", 
                        strtotime("+5 year"),
                        null,
                        "step"
                    ), 
                    new task(
                        "task2", 
                        "Validation du rapport de thèse", 
                        "Le comité scientifique a un mois pour valider le rapport de thèse soumis par l'étudiant.", 
                        "submit", 
                        strtotime("+1 month"),
                        "task1",
                        "step"
                    ), 
                    new task(
                        "task3", 
                        "Soutenance de la thèse", 
                        "Au courant du 8ème semestre, l'étudiant doit défendre sa soutenance auprès du Comité scientifique.", 
                        "defend", 
                        strtotime("+48 month"),
                        null,
                        "step"
                    )
                ],
                [new step("step", "Etape de doctorat")]
            ), 
            program::fromxml(simplexml_load_string(file_get_contents("local/task_autocreation/tests/test_data.xml")))
        );            
    }

}

?>