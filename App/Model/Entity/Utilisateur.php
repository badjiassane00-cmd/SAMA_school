<?php
require_once "Role.php";

class Utilisateur {
    public int $id;
    public string $nom;
    public string $prenom;
    public string $email;
    public string $password;
    public Roles $role;

    public function __construct(int $id = 0, string $nom = "", string $prenom = "", string $email = "", string $password = "", ?Role $role = null) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role ;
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

    public function getEmail(): string
    {
        return $this->email;
    }
     public function getPassword(): string
    {
        return $this->password;
    }

    public function getRole(): Roles
    {
        return $this->role;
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

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }
    public function setPassword(string $password): void
    {
        $this->password = $password;
    }
      public function setRole(Roles $role): void
    {
        $this->role = $role;
    }



  

  
}
