<?php

class AnneeScolaire{

    private $id;
    private $nom;
    private $date;
    private $actif;
    // private array $inscriptions;

    public function __construct($nom,$date,$actif){

        $this->nom=$nom;
        $this->date=$date;
        $this->actif=$actif;

    }

    public function getId()
    {
        return $this->id;
    }

    public function getNom(){

        return $this->nom ;

    }

    public function getDate(){

        return $this->date ;

    }

    public function getActif(){

        return $this->actif ;

    }

    // public function getInscriptions(){

    //     return $this->inscriptions;

    // }

}

