<?php

namespace App\Models;

/**
 * Modèle pour la gestion des trajets de covoiturage.
 *
 * Un trajet est caractérisé par des agences de départ/arrivée,
 * des GDH (groupe date-heure) de départ/arrivée, un nombre de places
 * totales et disponibles, ainsi que la personne à contacter (auteur).
 */
class TrajetModel extends Model
{
    /** @var string Nom de la table en base de données */
    protected string $table = 'trajets';

    /**
     * Retourne les trajets avec places disponibles et date future,
     * triés par date de départ croissante (page d'accueil publique).
     *
     * @return array<int, array<string,mixed>>
     */
    public function findAvailable(): array
    {
        $sql = "
            SELECT t.*,
                   ad.nom AS depart_nom,
                   aa.nom AS arrivee_nom
            FROM   trajets t
            JOIN   agences ad ON ad.id = t.agence_depart_id
            JOIN   agences aa ON aa.id = t.agence_arrivee_id
            WHERE  t.places_disponibles > 0
              AND  t.gdh_depart > NOW()
            ORDER BY t.gdh_depart ASC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Retourne tous les trajets avec places disponibles et date future,
     * enrichis des informations de l'auteur (pour les utilisateurs connectés).
     *
     * @return array<int, array<string,mixed>>
     */
    public function findAvailableWithAuthor(): array
    {
        $sql = "
            SELECT t.*,
                   ad.nom  AS depart_nom,
                   aa.nom  AS arrivee_nom,
                   u.nom   AS auteur_nom,
                   u.prenom AS auteur_prenom,
                   u.telephone AS auteur_telephone,
                   u.email AS auteur_email
            FROM   trajets t
            JOIN   agences ad ON ad.id = t.agence_depart_id
            JOIN   agences aa ON aa.id = t.agence_arrivee_id
            JOIN   utilisateurs u ON u.id = t.utilisateur_id
            WHERE  t.places_disponibles > 0
              AND  t.gdh_depart > NOW()
            ORDER BY t.gdh_depart ASC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Retourne tous les trajets pour l'administration (sans filtre de date ni de places).
     *
     * @return array<int, array<string,mixed>>
     */
    public function findAllWithDetails(): array
    {
        $sql = "
            SELECT t.*,
                   ad.nom  AS depart_nom,
                   aa.nom  AS arrivee_nom,
                   u.nom   AS auteur_nom,
                   u.prenom AS auteur_prenom
            FROM   trajets t
            JOIN   agences ad ON ad.id = t.agence_depart_id
            JOIN   agences aa ON aa.id = t.agence_arrivee_id
            JOIN   utilisateurs u ON u.id = t.utilisateur_id
            ORDER BY t.gdh_depart ASC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Retourne un trajet avec ses détails (agences + auteur) par son identifiant.
     *
     * @param  int                      $id Identifiant du trajet.
     * @return array<string,mixed>|false
     */
    public function findWithDetails(int $id): array|false
    {
        $sql = "
            SELECT t.*,
                   ad.nom  AS depart_nom,
                   aa.nom  AS arrivee_nom,
                   u.nom   AS auteur_nom,
                   u.prenom AS auteur_prenom,
                   u.telephone AS auteur_telephone,
                   u.email AS auteur_email
            FROM   trajets t
            JOIN   agences ad ON ad.id = t.agence_depart_id
            JOIN   agences aa ON aa.id = t.agence_arrivee_id
            JOIN   utilisateurs u ON u.id = t.utilisateur_id
            WHERE  t.id = :id
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Crée un nouveau trajet.
     *
     * @param  array<string,mixed> $data Données du trajet.
     * @return bool                      true en cas de succès.
     */
    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO trajets
                (agence_depart_id, agence_arrivee_id, gdh_depart, gdh_arrivee,
                 places_totales, places_disponibles, utilisateur_id)
            VALUES
                (:depart, :arrivee, :gdh_depart, :gdh_arrivee,
                 :places_totales, :places_disponibles, :user_id)
        ";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':depart'            => $data['agence_depart_id'],
            ':arrivee'           => $data['agence_arrivee_id'],
            ':gdh_depart'        => $data['gdh_depart'],
            ':gdh_arrivee'       => $data['gdh_arrivee'],
            ':places_totales'    => $data['places_totales'],
            ':places_disponibles' => $data['places_totales'],
            ':user_id'           => $data['utilisateur_id'],
        ]);
    }

    /**
     * Met à jour un trajet existant.
     *
     * Seul l'auteur du trajet peut le modifier. La vérification
     * de la propriété est effectuée dans le contrôleur.
     *
     * @param  int                  $id   Identifiant du trajet.
     * @param  array<string,mixed>  $data Nouvelles données.
     * @return bool                       true en cas de succès.
     */
    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE trajets
            SET agence_depart_id   = :depart,
                agence_arrivee_id  = :arrivee,
                gdh_depart         = :gdh_depart,
                gdh_arrivee        = :gdh_arrivee,
                places_totales     = :places_totales,
                places_disponibles = :places_disponibles
            WHERE id = :id
        ";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':depart'            => $data['agence_depart_id'],
            ':arrivee'           => $data['agence_arrivee_id'],
            ':gdh_depart'        => $data['gdh_depart'],
            ':gdh_arrivee'       => $data['gdh_arrivee'],
            ':places_totales'    => $data['places_totales'],
            ':places_disponibles' => $data['places_disponibles'],
            ':id'                => $id,
        ]);
    }
}
