<?php

class eleves
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $matricule;


    public function __construct(int $id = 0, string $nom = "", string $prenom = null, ?string $matricule = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
      
    }
     public function getId(): int
    {
        return $this->id;
    }
     public function getNom(): string
    {
        return $this->nom;
    }
      public function getPrenom(): string
    {
        return $this->prenom;
    }
      public function getMatricule(): string
    {
        return $this->matricule;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }
    public function setMatriculme(string $matricule): void
    {
        $this->matricule = $matricule;
    }







}




//  CREATE TABLE eleves(
//     id SERIAL PRIMARY KEY,
//     nom VARCHAR (50) NOT NULL,
//     prenom VARCHAR (50) NOT NULL,
//     matricule VARCHAR (30) UNIQUE NOT NULL
// );























// class Client
// {
//     private int $id;
//     private string $nom;
//     private ?string $telephone;
//     private ?string $email;
//     private float $limiteCredit;

//     public function __construct(int $id = 0, string $nom = "", ?string $telephone = null, ?string $email = null, float $limiteCredit = 0.0)
//     {
//         $this->id = $id;
//         $this->nom = $nom;
//         $this->telephone = $telephone;
//         $this->email = $email;
//         $this->limiteCredit = $limiteCredit;
//     }

//     public function getId(): int
//     {
//         return $this->id;
//     }