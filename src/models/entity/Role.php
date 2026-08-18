<?php

class Role{

    private $id;
    private $nomRole;
    // private array $utilisateurs;

    public function __construct($nomRole){

        $this->nomRole = $nomRole;

    }

    public function getId(){

        return $this->id;

    }

    public function getNomRole(){

        return $this->id;

    }

    // public function getUtilisateurs(){

    //     return $this->utilisateurs;

    // }
    
}