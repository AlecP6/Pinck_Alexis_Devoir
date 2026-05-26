<?php

declare(strict_types=1);

namespace Tests;

use App\Models\UserModel;
use App\Models\Database;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires du modèle UserModel.
 *
 * Couvre l'authentification des utilisateurs via la méthode authenticate().
 */
class UserModelTest extends TestCase
{
    /** @var PDO Base de données SQLite en mémoire */
    private static PDO $pdo;

    /**
     * Crée le schéma de test et insère un utilisateur de test.
     */
    public static function setUpBeforeClass(): void
    {
        self::$pdo = new PDO('sqlite::memory:');
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        self::$pdo->exec("
            CREATE TABLE utilisateurs (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                nom          TEXT NOT NULL,
                prenom       TEXT NOT NULL,
                telephone    TEXT NOT NULL,
                email        TEXT NOT NULL UNIQUE,
                mot_de_passe TEXT NOT NULL,
                role         TEXT NOT NULL DEFAULT 'user'
            )
        ");

        // Insertion d'un utilisateur avec mot de passe hashé "password"
        $hash = password_hash('password', PASSWORD_BCRYPT);
        $stmt = self::$pdo->prepare("
            INSERT INTO utilisateurs (nom, prenom, telephone, email, mot_de_passe, role)
            VALUES ('Martin', 'Alexandre', '0612345678', 'alexandre.martin@email.fr', :hash, 'user')
        ");
        $stmt->execute([':hash' => $hash]);

        // Admin
        $adminHash = password_hash('Admin1234!', PASSWORD_BCRYPT);
        $stmt2 = self::$pdo->prepare("
            INSERT INTO utilisateurs (nom, prenom, telephone, email, mot_de_passe, role)
            VALUES ('Admin', 'Admin', '0100000000', 'admin@covoiturage.fr', :hash, 'admin')
        ");
        $stmt2->execute([':hash' => $adminHash]);
    }

    /**
     * Injecte le PDO de test dans le singleton Database avant chaque test.
     */
    protected function setUp(): void
    {
        $dbInstance = $this->createMock(Database::class);
        $dbInstance->method('getPdo')->willReturn(self::$pdo);

        $reflection = new \ReflectionClass(Database::class);
        $property   = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, $dbInstance);
    }

    /**
     * Vérifie qu'un utilisateur avec des identifiants corrects est authentifié.
     */
    public function testAuthenticateWithValidCredentials(): void
    {
        $model  = new UserModel();
        $result = $model->authenticate('alexandre.martin@email.fr', 'password');

        $this->assertIsArray($result);
        $this->assertSame('Martin', $result['nom']);
        $this->assertSame('user', $result['role']);
    }

    /**
     * Vérifie qu'un mot de passe incorrect retourne false.
     */
    public function testAuthenticateWithWrongPassword(): void
    {
        $model  = new UserModel();
        $result = $model->authenticate('alexandre.martin@email.fr', 'mauvais_mdp');

        $this->assertFalse($result);
    }

    /**
     * Vérifie qu'un email inconnu retourne false.
     */
    public function testAuthenticateWithUnknownEmail(): void
    {
        $model  = new UserModel();
        $result = $model->authenticate('inconnu@example.com', 'password');

        $this->assertFalse($result);
    }

    /**
     * Vérifie que l'administrateur est authentifié avec son rôle correct.
     */
    public function testAuthenticateAdminRole(): void
    {
        $model  = new UserModel();
        $result = $model->authenticate('admin@covoiturage.fr', 'Admin1234!');

        $this->assertIsArray($result);
        $this->assertSame('admin', $result['role']);
    }

    /**
     * Vérifie que findByEmail retourne les données d'un utilisateur existant.
     */
    public function testFindByEmailReturnsUser(): void
    {
        $model  = new UserModel();
        $result = $model->findByEmail('alexandre.martin@email.fr');

        $this->assertIsArray($result);
        $this->assertSame('Alexandre', $result['prenom']);
    }

    /**
     * Vérifie que findByEmail retourne false pour un email inconnu.
     */
    public function testFindByEmailReturnsFalseForUnknown(): void
    {
        $model  = new UserModel();
        $result = $model->findByEmail('personne@example.com');

        $this->assertFalse($result);
    }
}
