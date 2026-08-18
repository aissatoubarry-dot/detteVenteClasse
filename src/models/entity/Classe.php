<?php

class Classe{

    private $id;
    private $nomClasse;
    private Etablissement $etablissement;
    // private array $inscriptions;

    public function __construct($nomClasse, Etablissement $etablissement ){

        $this->nomClasse = $nomClasse;
        $this->etablissement = $etablissement;

    }


    public function getId()
    {
        return $this->id;
    }

    public function getNomClasse(){

        return $this->nomClasse;

    }

    public function getEtablissement(){

        return $this->etablissement;

    }

    // public function getInscriptions(){

    //     return $this->inscriptions;

    // }



}



