<?php
namespace local_timeline_std;

class timeline_test extends \advanced_testcase{
    public function test_wgtsemester(): void {
        require_once("./local/timeline_std/lib/functions.php");
        $this->assertEquals(0, get_weight_semester(date_create("01/18/2023")));       
        $this->assertEquals(1, get_weight_semester(date_create("06/20/2023")));        
        $this->assertEquals(2, get_weight_semester(date_create("09/15/2023")));        
    }

    public function test_balsemester(): void {
        $this->assertEquals(0, balance_semester(date_create("02/24/2023"), date_create("05/02/2023")));       
        $this->assertEquals(0, balance_semester(date_create("10/01/2023"), date_create("12/21/2023")));       
        $this->assertEquals(1, balance_semester(date_create("01/18/2023"), date_create("06/20/2023")));       
        $this->assertEquals(1, balance_semester(date_create("06/20/2022"), date_create("09/15/2023")));        
        $this->assertEquals(2, balance_semester(date_create("01/18/2023"), date_create("09/15/2023")));   
        $this->assertEquals(-2, balance_semester(date_create("09/15/2022"), date_create("01/18/2023")));   
        $this->assertEquals(-1, balance_semester(date_create("09/15/2022"), date_create("05/05/2023")));   
        $this->assertEquals(-1, balance_semester(date_create("03/14/2022"), date_create("01/18/2023")));   

    }


    public function test_nbsemesters(): void {
        $this->assertEquals(0, get_number_of_semesters(date_create("09/22/2018"), date_create("12/24/2018")));   
        $this->assertEquals(0, get_number_of_semesters(date_create("10/18/2018"), date_create("02/04/2019")));   
        $this->assertEquals(1, get_number_of_semesters(date_create("10/18/2018"), date_create("05/03/2019")));   
        $this->assertEquals(2, get_number_of_semesters(date_create("10/18/2018"), date_create("12/10/2019")));   
        $this->assertEquals(2, get_number_of_semesters(date_create("10/18/2018"), date_create("02/09/2020")));   
        $this->assertEquals(3, get_number_of_semesters(date_create("10/18/2018"), date_create("02/23/2020")));   
        $this->assertEquals(4, get_number_of_semesters(date_create("10/18/2018"), date_create("10/10/2020")));   
        $this->assertEquals(4, get_number_of_semesters(date_create("10/18/2018"), date_create("01/11/2021")));   
        $this->assertEquals(5, get_number_of_semesters(date_create("10/18/2018"), date_create("03/13/2021")));   
        $this->assertEquals(6, get_number_of_semesters(date_create("10/18/2018"), date_create("09/15/2021")));   
        $this->assertEquals(6, get_number_of_semesters(date_create("10/18/2018"), date_create("01/31/2022")));   
        $this->assertEquals(7, get_number_of_semesters(date_create("10/18/2018"), date_create("04/17/2022")));   
        $this->assertEquals(8, get_number_of_semesters(date_create("10/18/2018"), date_create("10/30/2022")));   
        $this->assertEquals(8, get_number_of_semesters(date_create("10/18/2018"), date_create("01/18/2023")));   
        $this->assertEquals(9, get_number_of_semesters(date_create("10/18/2018"), date_create("02/28/2023")));   
        $this->assertEquals(10, get_number_of_semesters(date_create("10/18/2018"), date_create("10/18/2023")));   
        $this->assertEquals(0, get_number_of_semesters(date_create("03/20/2022"), date_create("07/01/2022")));        
        $this->assertEquals(1, get_number_of_semesters(date_create("03/20/2022"), date_create("10/10/2022")));        
        $this->assertEquals(1, get_number_of_semesters(date_create("03/20/2022"), date_create("01/17/2023")));        
        $this->assertEquals(2, get_number_of_semesters(date_create("03/20/2022"), date_create("06/29/2023")));        
        $this->assertEquals(3, get_number_of_semesters(date_create("03/20/2022"), date_create("11/24/2023")));        
        $this->assertEquals(3, get_number_of_semesters(date_create("03/20/2022"), date_create("02/01/2024")));        
        $this->assertEquals(4, get_number_of_semesters(date_create("03/20/2022"), date_create("04/17/2024")));        
        $this->assertEquals(5, get_number_of_semesters(date_create("03/20/2022"), date_create("09/22/2024")));        
        $this->assertEquals(5, get_number_of_semesters(date_create("03/20/2022"), date_create("02/14/2025")));        
        $this->assertEquals(6, get_number_of_semesters(date_create("03/20/2022"), date_create("06/11/2025")));        
        $this->assertEquals(7, get_number_of_semesters(date_create("03/20/2022"), date_create("12/08/2025")));        
        $this->assertEquals(7, get_number_of_semesters(date_create("03/20/2022"), date_create("02/11/2026")));        
        $this->assertEquals(8, get_number_of_semesters(date_create("03/20/2022"), date_create("05/16/2026")));        
        $this->assertEquals(9, get_number_of_semesters(date_create("03/20/2022"), date_create("10/01/2026")));        
        $this->assertEquals(9, get_number_of_semesters(date_create("03/20/2022"), date_create("02/03/2027")));        
        $this->assertEquals(10, get_number_of_semesters(date_create("03/20/2022"), date_create("03/20/2027")));        
        $this->assertEquals(0, get_number_of_semesters(date_create("01/18/2023"), date_create("02/10/2023")));       
        $this->assertEquals(1, get_number_of_semesters(date_create("01/18/2023"), date_create("05/22/2023")));       
        $this->assertEquals(2, get_number_of_semesters(date_create("01/18/2023"), date_create("12/15/2023")));       
        $this->assertEquals(2, get_number_of_semesters(date_create("01/18/2023"), date_create("01/02/2024")));       
        $this->assertEquals(3, get_number_of_semesters(date_create("01/18/2023"), date_create("03/09/2024")));       
        $this->assertEquals(4, get_number_of_semesters(date_create("01/18/2023"), date_create("10/21/2024")));       
        $this->assertEquals(4, get_number_of_semesters(date_create("01/18/2023"), date_create("01/31/2025")));       
        $this->assertEquals(5, get_number_of_semesters(date_create("01/18/2023"), date_create("04/17/2025")));       
        $this->assertEquals(6, get_number_of_semesters(date_create("01/18/2023"), date_create("09/18/2025")));       
        $this->assertEquals(6, get_number_of_semesters(date_create("01/18/2023"), date_create("02/08/2026")));       
        $this->assertEquals(7, get_number_of_semesters(date_create("01/18/2023"), date_create("05/10/2026")));       
        $this->assertEquals(8, get_number_of_semesters(date_create("01/18/2023"), date_create("11/12/2026")));       
        $this->assertEquals(8, get_number_of_semesters(date_create("01/18/2023"), date_create("02/11/2027")));       
        $this->assertEquals(9, get_number_of_semesters(date_create("01/18/2023"), date_create("03/19/2027")));       
        $this->assertEquals(10, get_number_of_semesters(date_create("01/18/2023"), date_create("12/02/2027")));       
        $this->assertEquals(10, get_number_of_semesters(date_create("01/18/2023"), date_create("01/18/2028")));       
    }

    public function test_addsemesters(): void {
        $this->assertEquals(date_create("second Sunday of February 2019"), add_semesters(date_create("10/18/2018"), 0));   
        $this->assertEquals(date_create("first Sunday of September 2019"), add_semesters(date_create("10/18/2018"), 1));   
        $this->assertEquals(date_create("second Sunday of February 2020"), add_semesters(date_create("10/18/2018"), 2));   
        $this->assertEquals(date_create("first Sunday of September 2020"), add_semesters(date_create("10/18/2018"), 3));   
        $this->assertEquals(date_create("second Sunday of February 2021"), add_semesters(date_create("10/18/2018"), 4));   
        $this->assertEquals(date_create("first Sunday of September 2021"), add_semesters(date_create("10/18/2018"), 5));   
        $this->assertEquals(date_create("second Sunday of February 2022"), add_semesters(date_create("10/18/2018"), 6));   
        $this->assertEquals(date_create("first Sunday of September 2022"), add_semesters(date_create("10/18/2018"), 7));   
        $this->assertEquals(date_create("second Sunday of February 2023"), add_semesters(date_create("10/18/2018"), 8));   
        $this->assertEquals(date_create("first Sunday of September 2023"), add_semesters(date_create("10/18/2018"), 9));   
        $this->assertEquals(date_create("second Sunday of February 2024"), add_semesters(date_create("10/18/2018"), 10));   
        $this->assertEquals(date_create("first Sunday of September 2020"), add_semesters(date_create("04/06/2020"), 0));   
        $this->assertEquals(date_create("second Sunday of February 2021"), add_semesters(date_create("04/06/2020"), 1));   
        $this->assertEquals(date_create("first Sunday of September 2021"), add_semesters(date_create("04/06/2020"), 2));   
        $this->assertEquals(date_create("second Sunday of February 2022"), add_semesters(date_create("04/06/2020"), 3));   
        $this->assertEquals(date_create("first Sunday of September 2022"), add_semesters(date_create("04/06/2020"), 4));   
        $this->assertEquals(date_create("second Sunday of February 2023"), add_semesters(date_create("04/06/2020"), 5));   
        $this->assertEquals(date_create("first Sunday of September 2023"), add_semesters(date_create("04/06/2020"), 6));   
        $this->assertEquals(date_create("second Sunday of February 2024"), add_semesters(date_create("04/06/2020"), 7));   
        $this->assertEquals(date_create("first Sunday of September 2024"), add_semesters(date_create("04/06/2020"), 8));   
        $this->assertEquals(date_create("second Sunday of February 2025"), add_semesters(date_create("04/06/2020"), 9));   
        $this->assertEquals(date_create("first Sunday of September 2025"), add_semesters(date_create("04/06/2020"), 10));   
        $this->assertEquals(date_create("second Sunday of February 2023"), add_semesters(date_create("01/20/2023"), 0));   
        $this->assertEquals(date_create("first Sunday of September 2023"), add_semesters(date_create("01/20/2023"), 1));   
        $this->assertEquals(date_create("second Sunday of February 2024"), add_semesters(date_create("01/20/2023"), 2));   
        $this->assertEquals(date_create("first Sunday of September 2024"), add_semesters(date_create("01/20/2023"), 3));   
        $this->assertEquals(date_create("second Sunday of February 2025"), add_semesters(date_create("01/20/2023"), 4));   
        $this->assertEquals(date_create("first Sunday of September 2025"), add_semesters(date_create("01/20/2023"), 5));   
        $this->assertEquals(date_create("second Sunday of February 2026"), add_semesters(date_create("01/20/2023"), 6));   
        $this->assertEquals(date_create("first Sunday of September 2026"), add_semesters(date_create("01/20/2023"), 7));   
        $this->assertEquals(date_create("second Sunday of February 2027"), add_semesters(date_create("01/20/2023"), 8));   
        $this->assertEquals(date_create("first Sunday of September 2027"), add_semesters(date_create("01/20/2023"), 9));   
        $this->assertEquals(date_create("second Sunday of February 2028"), add_semesters(date_create("01/20/2023"), 10));  
    }

}

?>