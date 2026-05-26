<?php

declare(strict_types=1);

namespace Tests;

use App\Models\AgenceModel;
use App\Models\Database;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires du modèle AgenceModel.
 *
 * Ces tests couvrent les opérations d'écriture en base de données :
 * création, modification et suppression d'une agence.
 * Une base SQLite en mémoire est utilisée pour isoler les tests.
 */
class AgenceModelTest extends TestCase
{
    /** @var PDO Base de données SQLite en mémoire pour les tests */
    private static PDO $pdo;

    /**
     * Initialise la base de données de test avant la première méthode de test.
     *
     * Crée une instance SQLite en mémoire et remplace la connexion PDO
     * du singleton Database par cette instance de test.
     */
    public static function setUpBeforeClass(): void
    {
        self::$pdo = new PDO('sqlite::memory:');
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        self::$pdo->exec("
            CREATE TABLE agences (
                id   INTEGER PRIMARY KEY AUTOINCREMENT,
                nom  TEXT NOT NULL UNIQUE
            )
        ");
    }

    /**
     * Réinitialise la table agences avant chaque test pour garantir l'isolation.
     */
    protected function setUp(): void
    {
        self::$pdo->exec("DELETE FROM agences");

        // Injection du PDO de test dans l'instance AgenceModel via Reflection
        $dbInstance = $this->createMock(Database::class);
        $dbInstance->method('getPdo')->willReturn(self::$pdo);

        $reflection = new \ReflectionClass(Database::class);
        $property   = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, $dbInstance);
    }

    /**
     * Vérifie qu'une agence peut être créée et récupérée.
     */
    public function testCreateAgence(): void
    {
        $model  = new AgenceModel();
        $result = $model->create('Paris');

        $this->assertTrue($result);

        $agences = $model->findAll();
        $this->assertCount(1, $agences);
        $this->assertSame('Paris', $agences[0]['nom']);
    }

    /**
     * Vérifie que la création d'une agence avec un nom dupliqué lève une exception.
     */
    public function testCreateDuplicateAgenceThrows(): void
    {
        $model = new AgenceModel();
        $model->create('Lyon');

        $this->expectException(\PDOException::class);
        $model->create('Lyon');
    }

    /**
     * Vérifie qu'une agence peut être modifiée.
     */
    public function testUpdateAgence(): void
    {
        $model = new AgenceModel();
        $model->create('Marseille');

        $agences = $model->findAll();
        $id      = (int) $agences[0]['id'];

        $result = $model->update($id, 'Marseille-Provence');

        $this->assertTrue($result);

        $updated = $model->find($id);
        $this->assertIsArray($updated);
        $this->assertSame('Marseille-Provence', $updated['nom']);
    }

    /**
     * Vérifie qu'une agence peut être supprimée.
     */
    public function testDeleteAgence(): void
    {
        $model = new AgenceModel();
        $model->create('Toulouse');

        $agences = $model->findAll();
        $id      = (int) $agences[0]['id'];

        $result = $model->delete($id);

        $this->assertTrue($result);
        $this->assertEmpty($model->findAll());
    }

    /**
     * Vérifie que existsByNom retourne true pour un nom existant.
     */
    public function testExistsByNomReturnsTrueWhenExists(): void
    {
        $model = new AgenceModel();
        $model->create('Nice');

        $this->assertTrue($model->existsByNom('Nice'));
    }

    /**
     * Vérifie que existsByNom retourne false pour un nom inexistant.
     */
    public function testExistsByNomReturnsFalseWhenNotExists(): void
    {
        $model = new AgenceModel();

        $this->assertFalse($model->existsByNom('Bordeaux'));
    }
}
