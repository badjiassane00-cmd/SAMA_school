<?php

class Roles {
    private int $id;
    private string $role;

    public function __construct(int $id = 0, string $role = "") {
        $this->id = $id;
        $this->role = $role;

    }


    public function getId(): int
    {
        return $this->id;
    }

    public function getRole(): int
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->nom = $role;
    }

     public function setId(int $id): void
    {
        $this->id = $id;
    }
    

}
