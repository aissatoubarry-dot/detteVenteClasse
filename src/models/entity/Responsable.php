<?php

class Responsable{

    private $id;
    private $nom;
    private $prenom;
    private $telephone;
    // private array $eleves;

    public function __construct($nom, $prenom, $telephone){

        $this->nom=$nom;
        $this->prenom=$prenom;
        $this->telephone=$telephone;
        
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNom(){

        return $this->nom;
    }

    public function getPrenom(){

        return $this->prenom;
    }

    public function getTelephone(){

        return $this->telephone;
    }

    // public function getEleves(){

    //     return $this->eleves;
    // }


}
