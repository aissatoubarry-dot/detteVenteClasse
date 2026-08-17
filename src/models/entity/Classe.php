<?php

class Classe{

    private $id;
    private $nomClasse;

    public function __construct($nomClasse){

        $this->nomClasse = $nomClasse;

    }

    public function getNomClasse(){

        return $this->nomClasse;

    }



}

