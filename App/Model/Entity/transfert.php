<?php
require_once "Inscription.php";

class Utilisateurs {
    private int $id;
    private string $typeTransfert;
    private Inscriptions $inscription;

    public function __construct(int $id = 0, string $typeTransfert = "",?Inscriptions $inscription=null) {
        $this->id = $id;
        $this->role = $typeTransfert;
        $this->inscription = $inscription;

    }


    public function getId(): int
    {
        return $this->id;
    }

    public function getTypeTransfert(): int
    {
        return $this->typeTransfert;
    }

     public function getInscription(): ?Inscriptions
    {
        return $this->inscription;
    }

    public function setInscription(Inscriptions $inscription): Inscriptions
    {
        $this->nom = $inscription;
    }

     public function setId(int $id): void
    {
        $this->id = $id;
    }
      public function setTypeTransfert(string $typeTransfert): void
    {
        $this->id = $id;
    }
    

}
