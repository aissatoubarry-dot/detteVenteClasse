<?php

class Transfert{

    private $id;
    private $typeTransfert;
    private Etablissement $etablissement;

    public function __construct($typeTransfert , Etablissement $etablissement){
       
        $this-> typeTransfert = $typeTransfert;
        $this-> etablissement = $etablissement;

    }

    public function getId(){

        return $this->id;

    }

    public function getTypeTransfert(){

        return $this-> typeTransfert;  

    }

    public function getEtablissement(){

        return $this-> etablissement;  

    }
}