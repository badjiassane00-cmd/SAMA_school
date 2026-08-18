<?php
require_once "Inscription.php";
class Etablissements
{
    private int $id;
    private string $nomEtablissement;
    private ?Inscription $inscription;

    public function __construct(int $id = 0, string $nomEtablissement = "", ?Inscription $inscription = null) {
        $this->id = $id;
        $this->nomEtablissement = $nomEtablissement;
        $this->inscription = $inscription;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNomEtablissement(): string
    {
        return $this->nomEtablissement;
    }

    public function getInscription(): ?Inscription
    {
        return $this->inscription;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomEtablissement(string $nomEtablissement): void
    {
        $this->nomEtablissement = $nomEtablissement;
    }

    public function setInscription(?Inscription $inscription): void
    {
        $this->inscription = $inscription;
    }
}