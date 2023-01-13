<?php

class timeout{

    private $days;
    private $tasktriggered;

    /**
     * Summary of __construct
     * @param int $timeamount
     * @param string $timescale
     */
    public function __construct(int $timeamount,string $timescale = 'semester',string $tasktriggered){
        $this->tasktriggered = $tasktriggered;
        $this->days = match($timescale){
            'year' => $timeamount * 365,
            'semester' => $timeamount * 180,
            'month' => $timeamount * 30,
            'week' => $timeamount * 7,
            default => $timeamount
        };
    }

    public function getnexttaskornull() : string|null{
        return ($this->tasktriggered == '') ? null : $this->tasktriggered;
    }
    /**
     * Summary of fromnode
     * @param SimpleXMLElement $node
     * @return timeout
     */
    public static function fromnode(SimpleXMLElement $node): timeout{
        $timescale = ($node["timescale"] == "") ? "semester" : strval($node["timescale"]);
        $timeamount = strval($node);
        $tasktriggered = strval($node['trigger']);
        $instance = new self($timeamount, $timescale,$tasktriggered);
        return $instance;
    }

}