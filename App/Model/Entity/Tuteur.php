<?php

class Tuteurs {
    private int $id;
    private string $nom;
    private string $telephone;

    public function __construct(int $id = 0, string $nom = "", string $telephone = "") {
        $this->id = $id;
        $this->nom = $nom;
        $this->telephone = $telephone;
    }
      public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

     public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }
}