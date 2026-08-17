<?php

class eleves
{
    private int $id;
    private string $nom;
    private \date $date;
    private int $actif;


    public function __construct(int $id = 0, string $nom = "", date $date = null, int $actif = 0)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->date = $date;
        $this->actif = $actif;
      
    }
     

}












// CREATE TABLE anneeScolaires(
//     id SERIAL PRIMARY KEY,
//     nom VARCHAR (30) UNIQUE NOT NULL,
//     date DATE DEFAULT CURRENT_DATE,
//     actif INTEGER DEFAULT 0
// );









