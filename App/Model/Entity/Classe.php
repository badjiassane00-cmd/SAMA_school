<?php

class Classes {
    private int $id;
    private string $nomclasse;

    public function __construct(int $id = 0, string $nomclasse = "") {
        $this->id = $id;
        $this->nomclasse = $nomclasse;

    }


    public function getId(): int
    {
        return $this->id;
    }

    public function getNomClasse(): int
    {
        return $this->nomClasse;
    }

    public function setNomClasse(string $nomClasse): void
    {
        $this->nom = $nomClasse;
    }

     public function setId(int $id): void
    {
        $this->id = $id;
    }
    

}
