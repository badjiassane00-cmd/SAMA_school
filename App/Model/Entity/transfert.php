<?php
require_once "Inscription.php";

class Transfert
{
    private int $id;
    private string $typeTransfert;
    private Inscription $inscription;

    public function __construct(string $typeTransfert, Inscription $inscription)
    {
        $this->typeTransfert = $typeTransfert;
        $this->inscription = $inscription;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTypeTransfert(): string
    {
        return $this->typeTransfert;
    }

    public function getInscription(): Inscription
    {
        return $this->inscription;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setTypeTransfert(string $typeTransfert): void
    {
        $this->typeTransfert = $typeTransfert;
    }

    public function setInscription(Inscription $inscription): void
    {
        $this->inscription = $inscription;
    }
}
