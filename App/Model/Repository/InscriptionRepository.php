<?php

class InscriptionRepository
{
    public static function getAllInscriptionsAndEleves(int $idAnnee): array
    {
        $sql = "select i.id, e.nom, e.prenom, e.matricule, c.nomClasse, t.nom as nom_tuteur, t.prenom as prenom_tuteur, t.telephone as telephone_tuteur, an.nom, an.actif, e.id as eleve_id, c.id as classe_id, t.id as tuteur_id, an.id as annee_id
            from inscriptions i
            inner join eleves e on e.id = i.eleve_id
            inner join tuteurs t on t.id = e.tuteur_id
            inner join classes c on c.id = i.classe_id
            inner join anneeScolaires an on an.id = i.annee_id
            where i.annee_id = :idAnnee";

        $resultats = Database::executeQuery($sql, ["idAnnee" => $idAnnee], false);

        $inscriptions = [];
        foreach ($resultats as $resultat) {
            $inscriptions[] = Inscription::toEntity($resultat);
        }

        return $inscriptions;
    }
}
