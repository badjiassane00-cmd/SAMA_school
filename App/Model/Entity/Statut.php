<?php

class Statuts {
    private int $id;
    private string $statut;

    public function __construct(int $id = 0, string $statut = "") {
        $this->id = $id;
        $this->role = $statut;

    }


    public function getId(): int
    {
        return $this->id;
    }

    public function getStatut(): int
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        $this->nom = $statut;
    }

     public function setId(int $id): void
    {
        $this->id = $id;
    }
    

}
