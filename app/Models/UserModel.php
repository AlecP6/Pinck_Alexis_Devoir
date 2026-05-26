<?php

namespace App\Models;

/**
 * Modèle pour la gestion des utilisateurs.
 *
 * Les données des employés sont extraites du SI RH ; aucune création,
 * modification ou suppression d'employé n'est prévue depuis l'application.
 */
class UserModel extends Model
{
    /** @var string Nom de la table en base de données */
    protected string $table = 'utilisateurs';

    /**
     * Retourne tous les utilisateurs triés par nom puis prénom.
     *
     * @return array<int, array<string,mixed>>
     */
    public function findAll(): array
    {
        return $this->pdo
            ->query("SELECT id, nom, prenom, telephone, email, role FROM utilisateurs ORDER BY nom ASC, prenom ASC")
            ->fetchAll();
    }

    /**
     * Recherche un utilisateur par son adresse email.
     *
     * @param  string                   $email Adresse email de l'utilisateur.
     * @return array<string,mixed>|false        Tableau associatif ou false si non trouvé.
     */
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM utilisateurs WHERE email = :email"
        );
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    /**
     * Vérifie les identifiants de connexion d'un utilisateur.
     *
     * @param  string                   $email    Adresse email.
     * @param  string                   $password Mot de passe en clair.
     * @return array<string,mixed>|false           Données utilisateur ou false si échec.
     */
    public function authenticate(string $email, string $password): array|false
    {
        $user = $this->findByEmail($email);

        if ($user === false) {
            return false;
        }

        if (!password_verify($password, $user['mot_de_passe'])) {
            return false;
        }

        return $user;
    }
}
