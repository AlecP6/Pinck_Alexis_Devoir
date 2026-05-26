<?php

namespace App\Models;

use PDO;

/**
 * Classe de base abstraite pour tous les modèles.
 *
 * Fournit un accès centralisé à la connexion PDO et des
 * méthodes utilitaires communes (find, findAll, insert, update, delete).
 */
abstract class Model
{
    /** @var PDO Connexion PDO partagée */
    protected PDO $pdo;

    /** @var string Nom de la table associée au modèle (à définir dans chaque sous-classe) */
    protected string $table = '';

    /**
     * Initialise la connexion PDO via le singleton Database.
     */
    public function __construct()
    {
        $this->pdo = Database::getInstance()->getPdo();
    }

    /**
     * Recherche un enregistrement par son identifiant.
     *
     * @param  int                      $id Identifiant de l'enregistrement.
     * @return array<string,mixed>|false    Tableau associatif ou false si non trouvé.
     */
    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Retourne tous les enregistrements de la table.
     *
     * @return array<int, array<string,mixed>>
     */
    public function findAll(): array
    {
        return $this->pdo->query("SELECT * FROM {$this->table}")->fetchAll();
    }

    /**
     * Supprime un enregistrement par son identifiant.
     *
     * @param  int  $id Identifiant de l'enregistrement à supprimer.
     * @return bool     true en cas de succès.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");

        return $stmt->execute([':id' => $id]);
    }
}
