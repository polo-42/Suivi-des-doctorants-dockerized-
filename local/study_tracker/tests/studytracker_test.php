<?php

namespace local_study_tracker;
global $CFG;
require_once("local/study_tracker/class/functions.php");
require_once("local/study_tracker/class/program.php");
require_once("local/study_tracker/class/task.php");
require_once("local/study_tracker/class/step.php");


class studytracker_test extends \advanced_testcase {
    public function test_wgtsemester(): void {
        $this->assertEquals(0, getweightsemesters(date_create("01/18/2023")));       
        $this->assertEquals(1, getweightsemesters(date_create("06/20/2023")));        
        $this->assertEquals(2, getweightsemesters(date_create("09/15/2023")));        
    }

    public function test_balsemester(): void {
        $this->assertEquals(0, balancesemesters(date_create("02/24/2023"), date_create("05/02/2023")));       
        $this->assertEquals(0, balancesemesters(date_create("10/01/2023"), date_create("12/21/2023")));       
        $this->assertEquals(1, balancesemesters(date_create("01/18/2023"), date_create("06/20/2023")));       
        $this->assertEquals(1, balancesemesters(date_create("06/20/2022"), date_create("09/15/2023")));        
        $this->assertEquals(2, balancesemesters(date_create("01/18/2023"), date_create("09/15/2023")));   
        $this->assertEquals(-2, balancesemesters(date_create("09/15/2022"), date_create("01/18/2023")));   
        $this->assertEquals(-1, balancesemesters(date_create("09/15/2022"), date_create("05/05/2023")));   
        $this->assertEquals(-1, balancesemesters(date_create("03/14/2022"), date_create("01/18/2023")));   

    }


    public function test_nbsemesters(): void {
        $this->assertEquals(0, getsemesters(date_create("09/22/2018"), date_create("12/24/2018")));   
        $this->assertEquals(0, getsemesters(date_create("10/18/2018"), date_create("02/04/2019")));   
        $this->assertEquals(1, getsemesters(date_create("10/18/2018"), date_create("05/03/2019")));   
        $this->assertEquals(2, getsemesters(date_create("10/18/2018"), date_create("12/10/2019")));   
        $this->assertEquals(2, getsemesters(date_create("10/18/2018"), date_create("02/09/2020")));   
        $this->assertEquals(3, getsemesters(date_create("10/18/2018"), date_create("02/23/2020")));   
        $this->assertEquals(4, getsemesters(date_create("10/18/2018"), date_create("10/10/2020")));   
        $this->assertEquals(4, getsemesters(date_create("10/18/2018"), date_create("01/11/2021")));   
        $this->assertEquals(5, getsemesters(date_create("10/18/2018"), date_create("03/13/2021")));   
        $this->assertEquals(6, getsemesters(date_create("10/18/2018"), date_create("09/15/2021")));   
        $this->assertEquals(6, getsemesters(date_create("10/18/2018"), date_create("01/31/2022")));   
        $this->assertEquals(7, getsemesters(date_create("10/18/2018"), date_create("04/17/2022")));   
        $this->assertEquals(8, getsemesters(date_create("10/18/2018"), date_create("10/30/2022")));   
        $this->assertEquals(8, getsemesters(date_create("10/18/2018"), date_create("01/18/2023")));   
        $this->assertEquals(9, getsemesters(date_create("10/18/2018"), date_create("02/28/2023")));   
        $this->assertEquals(10, getsemesters(date_create("10/18/2018"), date_create("10/18/2023")));   
        $this->assertEquals(0, getsemesters(date_create("03/20/2022"), date_create("07/01/2022")));        
        $this->assertEquals(1, getsemesters(date_create("03/20/2022"), date_create("10/10/2022")));        
        $this->assertEquals(1, getsemesters(date_create("03/20/2022"), date_create("01/17/2023")));        
        $this->assertEquals(2, getsemesters(date_create("03/20/2022"), date_create("06/29/2023")));        
        $this->assertEquals(3, getsemesters(date_create("03/20/2022"), date_create("11/24/2023")));        
        $this->assertEquals(3, getsemesters(date_create("03/20/2022"), date_create("02/01/2024")));        
        $this->assertEquals(4, getsemesters(date_create("03/20/2022"), date_create("04/17/2024")));        
        $this->assertEquals(5, getsemesters(date_create("03/20/2022"), date_create("09/22/2024")));        
        $this->assertEquals(5, getsemesters(date_create("03/20/2022"), date_create("02/14/2025")));        
        $this->assertEquals(6, getsemesters(date_create("03/20/2022"), date_create("06/11/2025")));        
        $this->assertEquals(7, getsemesters(date_create("03/20/2022"), date_create("12/08/2025")));        
        $this->assertEquals(7, getsemesters(date_create("03/20/2022"), date_create("02/11/2026")));        
        $this->assertEquals(8, getsemesters(date_create("03/20/2022"), date_create("05/16/2026")));        
        $this->assertEquals(9, getsemesters(date_create("03/20/2022"), date_create("10/01/2026")));        
        $this->assertEquals(9, getsemesters(date_create("03/20/2022"), date_create("02/03/2027")));        
        $this->assertEquals(10, getsemesters(date_create("03/20/2022"), date_create("03/20/2027")));        
        $this->assertEquals(0, getsemesters(date_create("01/18/2023"), date_create("02/10/2023")));       
        $this->assertEquals(1, getsemesters(date_create("01/18/2023"), date_create("05/22/2023")));       
        $this->assertEquals(2, getsemesters(date_create("01/18/2023"), date_create("12/15/2023")));       
        $this->assertEquals(2, getsemesters(date_create("01/18/2023"), date_create("01/02/2024")));       
        $this->assertEquals(3, getsemesters(date_create("01/18/2023"), date_create("03/09/2024")));       
        $this->assertEquals(4, getsemesters(date_create("01/18/2023"), date_create("10/21/2024")));       
        $this->assertEquals(4, getsemesters(date_create("01/18/2023"), date_create("01/31/2025")));       
        $this->assertEquals(5, getsemesters(date_create("01/18/2023"), date_create("04/17/2025")));       
        $this->assertEquals(6, getsemesters(date_create("01/18/2023"), date_create("09/18/2025")));       
        $this->assertEquals(6, getsemesters(date_create("01/18/2023"), date_create("02/08/2026")));       
        $this->assertEquals(7, getsemesters(date_create("01/18/2023"), date_create("05/10/2026")));       
        $this->assertEquals(8, getsemesters(date_create("01/18/2023"), date_create("11/12/2026")));       
        $this->assertEquals(8, getsemesters(date_create("01/18/2023"), date_create("02/11/2027")));       
        $this->assertEquals(9, getsemesters(date_create("01/18/2023"), date_create("03/19/2027")));       
        $this->assertEquals(10, getsemesters(date_create("01/18/2023"), date_create("12/02/2027")));       
        $this->assertEquals(10, getsemesters(date_create("01/18/2023"), date_create("01/18/2028")));       
    }

    public function test_addsemesters(): void {
        $this->assertEquals(date_create("second Sunday of February 2019"), addsemesters(date_create("10/18/2018"), 0));   
        $this->assertEquals(date_create("first Sunday of September 2019"), addsemesters(date_create("10/18/2018"), 1));   
        $this->assertEquals(date_create("second Sunday of February 2020"), addsemesters(date_create("10/18/2018"), 2));   
        $this->assertEquals(date_create("first Sunday of September 2020"), addsemesters(date_create("10/18/2018"), 3));   
        $this->assertEquals(date_create("second Sunday of February 2021"), addsemesters(date_create("10/18/2018"), 4));   
        $this->assertEquals(date_create("first Sunday of September 2021"), addsemesters(date_create("10/18/2018"), 5));   
        $this->assertEquals(date_create("second Sunday of February 2022"), addsemesters(date_create("10/18/2018"), 6));   
        $this->assertEquals(date_create("first Sunday of September 2022"), addsemesters(date_create("10/18/2018"), 7));   
        $this->assertEquals(date_create("second Sunday of February 2023"), addsemesters(date_create("10/18/2018"), 8));   
        $this->assertEquals(date_create("first Sunday of September 2023"), addsemesters(date_create("10/18/2018"), 9));   
        $this->assertEquals(date_create("second Sunday of February 2024"), addsemesters(date_create("10/18/2018"), 10));   
        $this->assertEquals(date_create("first Sunday of September 2020"), addsemesters(date_create("04/06/2020"), 0));   
        $this->assertEquals(date_create("second Sunday of February 2021"), addsemesters(date_create("04/06/2020"), 1));   
        $this->assertEquals(date_create("first Sunday of September 2021"), addsemesters(date_create("04/06/2020"), 2));   
        $this->assertEquals(date_create("second Sunday of February 2022"), addsemesters(date_create("04/06/2020"), 3));   
        $this->assertEquals(date_create("first Sunday of September 2022"), addsemesters(date_create("04/06/2020"), 4));   
        $this->assertEquals(date_create("second Sunday of February 2023"), addsemesters(date_create("04/06/2020"), 5));   
        $this->assertEquals(date_create("first Sunday of September 2023"), addsemesters(date_create("04/06/2020"), 6));   
        $this->assertEquals(date_create("second Sunday of February 2024"), addsemesters(date_create("04/06/2020"), 7));   
        $this->assertEquals(date_create("first Sunday of September 2024"), addsemesters(date_create("04/06/2020"), 8));   
        $this->assertEquals(date_create("second Sunday of February 2025"), addsemesters(date_create("04/06/2020"), 9));   
        $this->assertEquals(date_create("first Sunday of September 2025"), addsemesters(date_create("04/06/2020"), 10));   
        $this->assertEquals(date_create("second Sunday of February 2023"), addsemesters(date_create("01/20/2023"), 0));   
        $this->assertEquals(date_create("first Sunday of September 2023"), addsemesters(date_create("01/20/2023"), 1));   
        $this->assertEquals(date_create("second Sunday of February 2024"), addsemesters(date_create("01/20/2023"), 2));   
        $this->assertEquals(date_create("first Sunday of September 2024"), addsemesters(date_create("01/20/2023"), 3));   
        $this->assertEquals(date_create("second Sunday of February 2025"), addsemesters(date_create("01/20/2023"), 4));   
        $this->assertEquals(date_create("first Sunday of September 2025"), addsemesters(date_create("01/20/2023"), 5));   
        $this->assertEquals(date_create("second Sunday of February 2026"), addsemesters(date_create("01/20/2023"), 6));   
        $this->assertEquals(date_create("first Sunday of September 2026"), addsemesters(date_create("01/20/2023"), 7));   
        $this->assertEquals(date_create("second Sunday of February 2027"), addsemesters(date_create("01/20/2023"), 8));   
        $this->assertEquals(date_create("first Sunday of September 2027"), addsemesters(date_create("01/20/2023"), 9));   
        $this->assertEquals(date_create("second Sunday of February 2028"), addsemesters(date_create("01/20/2023"), 10));  
    }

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
                        "step",
                        null
                    ), 
                    new task(
                        "task2", 
                        "Validation du rapport de thèse", 
                        "Le comité scientifique a un mois pour valider le rapport de thèse soumis par l'étudiant.", 
                        "submit", 
                        strtotime("+1 month"),
                        "task1",
                        "step",
                        null
                    ), 
                    new task(
                        "task3", 
                        "Soutenance de la thèse", 
                        "Au courant du 8ème semestre, l'étudiant doit défendre sa soutenance auprès du Comité scientifique.", 
                        "defend", 
                        strtotime("+48 month"),
                        null,
                        "step",
                        null
                    )
                ],
                [new step("step", "Etape de doctorat")]
            ), 
            program::fromxml(simplexml_load_string(file_get_contents("./local/study_tracker/tests/test_data.xml")))
        );            
    }

}

?>