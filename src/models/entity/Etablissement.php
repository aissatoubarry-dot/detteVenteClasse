<?php

class Etablissement{

    private $id;
    private $nomEtablissement;
    // private array $classes;

    public function __construct($nomEtablissement ){

        $this->nomEtablissement = $nomEtablissement;

    }


    public function getId()
    {
        return $this->id;
    }

    public function getNomEtablissement(){

        return $this->nomEtablissement;

    }

    // public function getClasses(){

    //     return $this->classes;

    // }


}