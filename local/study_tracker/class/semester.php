<?php
class semester{

    /**
     * Summary of getsemesters : get semester amount between two dates
     * @param int $from the starting date (unix timestamp)
     * @param int $to the ending date (unix timestamp)
     * @return int
     */
    public static function getsemesters(int $from,int $to) : int{
        $startingdate = new DateTime("@$from");
        $endingdate = new DateTime("@$to");
    
        //Récupération de l'année d'une date
        $startingyear = $startingdate->format("Y");
        $endingyear = $endingdate->format("Y");
            
        $result = ($endingyear - $startingyear) * 2 + self::balancesemesters($startingdate, $endingdate);
        return $result;
    }

    /**
     * Summary of addsemesters : add an amount of semesters for a date 
     * @param int $from
     * @param int $semesters
     * @return DateTime|bool the new date (offset by the amount of semesters)
     */
    public static function addsemesters(int $from,int $semesters){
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
    
    /**
     * Summary of balancesemesters
     * @param DateTime $start
     * @param DateTime $end
     * @return int
     */
    private static function balancesemesters(DateTime $start,DateTime $end){
        $weightstart = self::getweightsemesters($start);
        $weightend = self::getweightsemesters($end);
    
        if (($weightstart != -1) && ($weightend != -1)) {
            return self::getweightsemesters($end) - self::getweightsemesters($start);
        } else {
            return 0;
        }
    }
    
    /**
     * Summary of getweightsemesters
     * @param DateTime $date
     * @return int
     */
    private static function getweightsemesters(DateTime $date){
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
