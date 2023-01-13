<?php

interface graphelement{
    /**
     * Summary of getid : return element id 
     * @return string
     */
    public function getid(): string;
    /**
     * Summary of getnext : return next element id
     * @return string
     */
    public function getnext(): string|null ;
}