<?php

class AnneeScolaires
{
    private int $id;
    private string $nom;
    private DateTime $date;
    private int $actif;

    public function __construct(int $id = 0, string $nom = "", ?DateTime $date = null, int $actif = 0) {
        $this->id = $id;
        $this->nom = $nom;
        $this->date = $date ?? new DateTime();
        $this->actif = $actif;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getDate(): DateTime
    {
        return $this->date;
    }

    public function getActif(): int
    {
        return $this->actif;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setDate(DateTime $date): void
    {
        $this->date = $date;
    }

    public function setActif(int $actif): void
    {
        $this->actif = $actif;
    }
}