<?php

class Utilisateur{


    private $id;
    private $nom;
    private $prenom;
    private $telephone;
    private $email;
    private Role $role;

    public function __construct($nom, $prenom, $telephone ,  $email, Role $role )
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->role = $role;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function getPrenom()
    {
        return $this->prenom;
    }

    public function getTelephone()
    {
        return $this->telephone;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getRole(){

        return $this->role;
    }



}