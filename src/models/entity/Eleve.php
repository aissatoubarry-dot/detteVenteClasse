<?php

class Eleve
{
    private $id;
    private $nom;
    private $prenom;
    private $dateNaissance;
    private $nomEtablissement;
    private $matricule;
    private $nomCompletResponsable;
    private $telephoneResponsable;


    public function __construct($nom, $prenom, $dateNaissance ,  $nomEtablissement, $matricule, $nomCompletResponsable, $telephoneResponsable)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->nomEtablissement = $nomEtablissement;
        $this->matricule = $matricule;
        $this->nomCompletResponsable = $nomCompletResponsable;
        $this->telephoneResponsable = $telephoneResponsable;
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

    public function getNomEtablissement()
    {
        return $this->nomEtablissement;
    }

    public function getMatricule()
    {
        return $this->matricule;
    }

    public function getNomCompletResponsable()
    {
        return $this->nomCompletResponsable;
    }


    public function getTelephoneResponsable()
    {
        return $this->telephoneResponsable;
    }

}
