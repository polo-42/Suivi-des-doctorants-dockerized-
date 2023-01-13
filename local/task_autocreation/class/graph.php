<?php
class graph{

    private $elements;
    
    /**
     * Summary of __construct
     * @param array<graphelement> $elements
     */
    public function __construct(array $elements){
        $this->elements = self::creategraph($elements);
    }

    /**
     * Summary of getElements : get an array of element (without the adjacent elements)
     * @return array
     */
    public function getElements(){
        $elements = array();
        foreach($this->elements as $element){
            array_push($elements,$element[0]);
        }
        return $elements;
    }

    /**
     * Summary of creategraph : creategraph is a graph based on adjacency list for elements that implement graphelement
     * @param array<graphelement> $elements
     * @param int|void $current
     * @param array|void $graph
     * @return array a graph of elements
     */
    private static function creategraph(array $elements,int $current = 0,array $graph = null): array {
        if ($graph == null){
            $graph = self::preparegraph($elements);
        }
        $currentelement = $elements[$current];
        if ($currentelement instanceof graphelement){
            self::addnextelement($graph, $currentelement);
            if ((count($elements)-1) == $current){
                return $graph;
            }
            else{
                return self::creategraph($elements,$current+1,$graph);
            }
        }
        else{
            throw new InvalidArgumentException('Element must implement graphelement');
        }
    }

    /**
     * Summary of preparegraph : initializazion of adjacency list
     * @param array $elements
     * @return array<array>
     */
    private static function preparegraph(array $elements) : array{
        $graph = array();
        foreach($elements as $element){
            $graph += [$element->getid() => [$element]];
        }
        return $graph;
    }

    /**
     * Summary of addnextelement : add the element as adjacent node in graph
     * @param array $graph
     * @param graphelement $element
     * @return void
     */
    private static function addnextelement(array $graph,graphelement $element) : void{
        $nextelement = $element->getnext();
        if ($nextelement != null){
            array_push($graph[$element->getid()], $nextelement);
        }
    }

}