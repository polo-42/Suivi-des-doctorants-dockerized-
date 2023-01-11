<?php

class timeout{

    private $timescale;
    private $timeamount;

    public function __construct($timeamount,$timescale){
        $this->timescale = $timescale;
        $this->timeamount = $timeamount;
    }

    public static function fromnode($node){
        $timescale = strval($node["timescale"]);
        $timeamount = strval($node);
        $instance = new self($timeamount, $timescale);
        return $instance;
    }
}