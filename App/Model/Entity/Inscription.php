<?php
require_once "Eleve.php";
require_once "AnneeScolaire.php";
require_once "Classe.php";
require_once "Statut.php";

class Inscriptions
{
    private int $id;
    private Eleves $eleve;
    private AnneeScolaires $anneeScolaire;
    private Classes $classe;
    private Statuts $statut;

    public function __construct(int $id = 0, ?Eleve $eleve = null, ?AnneeScolaire $anneeScolaire = null,?Classe $classe = null, ?Statuts $statut=null) {
        $this->id = $id;
        $this->eleve = $eleve;
        $this->anneeScolaire = $anneeScolaire;
        $this->classe = $classe;
        $this->statut = $statut;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEleve(): ?Eleve
    {
        return $this->eleve;
    }

    public function getAnneeScolaire(): ?AnneeScolaire
    {
        return $this->anneeScolaire;
    }

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }
    public function getStatut(): ?Statuts
    {
        return $this->statut;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEleve(Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function setAnneeScolaire(AnneeScolaire $anneeScolaire): void
    {
        $this->anneeScolaire = $anneeScolaire;
    }

    public function setClasse(Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setStatut(Statuts $statut): void
    {
        $this->statut = $statut;
    }
}