<?php
require_once "Eleve.php";
require_once "AnneScolaire.php";
require_once "Classe.php";

class Inscription
{
    private int $id;
    private Eleve $eleve;
    private Classe $classe;
    private Annescolaire $annescolaire;

    public function __construct(Eleve $eleve, Classe $classe, Annescolaire $annescolaire)
    {
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->annescolaire = $annescolaire;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEleve(): Eleve
    {
        return $this->eleve;
    }

    public function getClasse(): Classe
    {
        return $this->classe;
    }

    public function getAnnescoalire(): Annescolaire
    {
        return $this->annescolaire;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEleve(Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function setClasse(Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setAnnescolaire(Annescolaire $annescolaire): void
    {
        $this->annescolaire = $annescolaire;
    }

    public static function toEntity(\stdClass $obj): Inscription
    {
        $inscription = new Inscription(
            Eleve::toEntity($obj),
            Classe::toEntity($obj),
            Annescolaire::toEntity($obj)
        );
        $inscription->setId((int) $obj->id);
        return $inscription;
    }
}
