<?php

class Incription{

    private $id;
    private AnneeScolaire $annee;
    private Eleve $eleve;
    private Classe $classe;

    public function __construct(AnneeScolaire $annee, Eleve $eleve, Classe $classe){

        $this->annee=$annee;
        $this->eleve=$eleve;
        $this->classe=$classe;

    }


    public function getId(){

        return $this->id;
    }

    public function getAnnee(){

        return $this->annee ;

    }

    public function getEleve(){

        return $this->eleve ;

    }

    public function getClasse(){

        return $this->classe ;

    }

   

}



