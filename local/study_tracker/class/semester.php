<?php
class semester{
    public static function getsemesters($from,$to) : int{
        $startingdate = new DateTime("@$from");
        $endingdate = new DateTime("@$to");
    
        //Récupération de l'année d'une date
        $startingyear = $startingdate->format("Y");
        $endingyear = $endingdate->format("Y");
            
        $result = ($endingyear - $startingyear) * 2 + self::balancesemesters($startingdate, $endingdate);
        return $result;
    }

    public static function addsemesters($from,$semesters){
        $startingdate = new DateTime("@$from");
        $weightstart = self::getweightsemesters($startingdate);
        $weightstart = ($weightstart == 0 || $weightstart== 2) ? 1 : 0;
    
        $offsets = self::getweightsemesters($startingdate) + $semesters;
        $weightsemester = $offsets%2; 
        $offsety = floor($offsets / 2);
        $startingyear = intval($startingdate->format("Y"));
        if($weightsemester==0){
            return date_create("second Sunday of February " . strval($startingyear + $offsety));
        } else if($weightsemester==1){
            return date_create("second Sunday of September " . strval($startingyear + $offsety));
        } else{
            return false;
        }
        
    }
    
    private static function balancesemesters($start, $end){
        $weightstart = self::getweightsemesters($start);
        $weightend = self::getweightsemesters($end);
    
        if (($weightstart != -1) && ($weightend != -1)) {
            return self::getweightsemesters($end) - self::getweightsemesters($start);
        } else {
            return 0;
        }
    }
    
    private static function getweightsemesters($date){
        $currentyear = intval($date->format("Y"));
        $date = $date->format('Y-m-d');
    
        if (($date > date('Y-m-d', strtotime("second Monday of September " . strval($currentyear - 1)))) && ($date < date('Y-m-d', strtotime("third Monday of February " . strval($currentyear))))) {
            return 0;
        }
        elseif (($date >= date('Y-m-d', strtotime("third Monday of February " . strval($currentyear)))) && ($date < date('Y-m-d', strtotime("second Monday of September " . strval($currentyear))))) {
            return 1;
        }
        elseif (($date >= date('Y-m-d', strtotime("second Monday of September " . strval($currentyear)))) && ($date < date('Y-m-d', strtotime("third Monday of February " . strval($currentyear + 1))))) {
            return 2;
        } 
        else {
            return -1;
        }
    }
}
