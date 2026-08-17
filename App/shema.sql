CREATE TABLE anneeScolaires(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (30) UNIQUE NOT NULL,
    date DATE DEFAULT CURRENT_DATE,
    actif INTEGER DEFAULT 0
);

 CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    prenom VARCHAR (50) NOT NULL,
    matricule VARCHAR (30) UNIQUE NOT NULL
);

CREATE TABLE classes(
    id SERIAL PRIMARY KEY,
    nomClasse VARCHAR (30) UNIQUE NOT NULL
);

 CREATE TABLE inscriptions(
    id SERIAL PRIMARY KEY,
    annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE
);

 CREATE TABLE roles(
    id SERIAL PRIMARY KEY,
    nomRole VARCHAR (50) NOT NULL
);

 CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    nom VARCHAR (50) NOT NULL,
    prenom VARCHAR (50) NOT NULL,
    telephone VARCHAR (30) UNIQUE NOT NULL,
    email VARCHAR (30) UNIQUE NOT NULL,
    role_id INT REFERENCES roles(id)
);

 CREATE TABLE periodes(
    id SERIAL PRIMARY KEY,
    nomPeriode VARCHAR (50) UNIQUE NOT NULL
);

 CREATE TABLE reponsable(
    id SERIAL PRIMARY KEY,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE
);


 CREATE TABLE Reinscriptions(
    id SERIAL PRIMARY KEY,
    annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE
);


 CREATE TABLE Etablissements(
     id SERIAL PRIMARY KEY,
     nomEtablissement VARCHAR (50) NOT NULL
 );



CREATE TABLE Transfert_Entrants(
        id SERIAL PRIMARY KEY,
          etablissement_id INT REFERENCES etablissement(id) ON DELETE CASCADE,
        eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE
      
);


CREATE TABLE Transfer_Sortants(
    id SERIAL PRIMARY KEY,
    etablissement_id INT REFERENCES etablissement(id) ON DELETE CASCADE,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE
      
);

