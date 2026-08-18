<?php

class Eleve {

    private $id;
    private $nom;
    private $prenom;
    private $dateNaissance;
    private $matricule;
    private Statut $statut;
    private Responsable $responsable;
    // private array $inscriptions;
 

    public function __construct($nom, $prenom, $dateNaissance ,  $matricule, Statut $statut , Responsable $responsable)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->matricule = $matricule;
        $this->statut = $statut;
        $this->responsable = $responsable;
       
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

    public function getDateNaissance()
    {
        return $this->dateNaissance;
    }

    public function getMatricule()
    {
        return $this->matricule;
    }

    public function getStatut(){

        return $this->statut;
    }

    public function getResponsable(){

        return $this->responsable;
    }

    // public function getInscriptions(){

    //     return $this->inscriptions;

    // }

}
