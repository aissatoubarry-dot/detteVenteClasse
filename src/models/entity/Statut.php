<?php

class Statut{

    private $id;
    private $nomStatut;
    // private array $eleves;

    public function __construct($nomStatut){

        $this->nomStatut=$nomStatut;
        
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNomStatut(){

        return $this->nomStatut;
    }

    // public function getEleves(){

    //     return $this->eleves;
    // }


}
