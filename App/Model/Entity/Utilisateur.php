<?php
require_once "Role.php";

class Utilisateur
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private string $email;
    private string $password;
    private Role $role;

    public function __construct(string $nom, string $prenom, string $telephone, string $email, string $password, Role $role)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getRole(): Role
    {
        return $this->role;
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

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function setRole(Role $role): void
    {
        $this->role = $role;
    }

    public static function toEntity(\stdClass $obj): self
    {
        return new self(
            nom: $obj->nom,
            prenom: $obj->prenom,
            telephone: $obj->telephone,
            email: $obj->email,
            password: $obj->password,
            role: Role::toEntity($obj)
        );
    }
}
