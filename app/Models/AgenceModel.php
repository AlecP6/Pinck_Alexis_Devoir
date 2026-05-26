<?php

namespace App\Models;

/**
 * Modèle pour la gestion des agences (villes).
 *
 * Opérations disponibles : consultation, création, modification et suppression.
 * La modification des agences est réservée à l'administrateur.
 */
class AgenceModel extends Model
{
    /** @var string Nom de la table en base de données */
    protected string $table = 'agences';

    /**
     * Retourne toutes les agences triées par nom.
     *
     * @return array<int, array<string,mixed>>
     */
    public function findAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM agences ORDER BY nom ASC")
            ->fetchAll();
    }

    /**
     * Crée une nouvelle agence.
     *
     * @param  string $nom Nom de l'agence.
     * @return bool        true en cas de succès.
     */
    public function create(string $nom): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO agences (nom) VALUES (:nom)");

        return $stmt->execute([':nom' => trim($nom)]);
    }

    /**
     * Met à jour le nom d'une agence existante.
     *
     * @param  int    $id  Identifiant de l'agence.
     * @param  string $nom Nouveau nom.
     * @return bool        true en cas de succès.
     */
    public function update(int $id, string $nom): bool
    {
        $stmt = $this->pdo->prepare("UPDATE agences SET nom = :nom WHERE id = :id");

        return $stmt->execute([':nom' => trim($nom), ':id' => $id]);
    }

    /**
     * Vérifie si une agence portant ce nom existe déjà.
     *
     * @param  string   $nom Nom à vérifier.
     * @param  int|null $excludeId Identifiant à exclure lors d'une modification.
     * @return bool
     */
    public function existsByNom(string $nom, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare(
                "SELECT COUNT(*) FROM agences WHERE nom = :nom AND id != :id"
            );
            $stmt->execute([':nom' => trim($nom), ':id' => $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM agences WHERE nom = :nom");
            $stmt->execute([':nom' => trim($nom)]);
        }

        return (int) $stmt->fetchColumn() > 0;
    }
}
