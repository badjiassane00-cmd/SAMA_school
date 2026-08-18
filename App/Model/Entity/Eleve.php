<?php
require_once "Tuteur.php";

class Eleve
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $matricule;
    private Tuteur $tuteur;

    public function __construct(string $nom, string $prenom, string $matricule, Tuteur $tuteur)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->tuteur = $tuteur;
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

    public function getTuteur(): Tuteur
    {
        return $this->tuteur;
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

    public function setMatricule(string $matricule): void
    {
        $this->matricule = $matricule;
    }

    public function setTuteur(Tuteur $tuteur): void
    {
        $this->tuteur = $tuteur;
    }

    public static function toEntity(\stdClass $obj): self
    {
        return new self(
            nom: $obj->nom,
            prenom: $obj->prenom,
            matricule: $obj->matricule,
            tuteur: Tuteur::toEntity($obj)
        );
    }
}
