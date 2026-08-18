<?php

class Tuteur
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;

    public function __construct(string $nom, string $prenom, string $telephone)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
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

    public function getPrenom(): string
    {
        return $this->prenom;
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

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public static function toEntity(\stdClass $obj): self
    {
        return new self(
            nom: $obj->nom_tuteur,
            prenom: $obj->prenom_tuteur,
            telephone: $obj->telephone_tuteur
        );
    }
}
