<?php

declare(strict_types=1);

namespace Tests;

use App\Models\TrajetModel;
use App\Models\Database;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires du modèle TrajetModel.
 *
 * Couvre les opérations d'écriture : création, modification et suppression
 * d'un trajet. Une base SQLite en mémoire est utilisée pour isoler les tests.
 */
class TrajetModelTest extends TestCase
{
    /** @var PDO Base de données SQLite en mémoire */
    private static PDO $pdo;

    /**
     * Crée le schéma de test en mémoire.
     */
    public static function setUpBeforeClass(): void
    {
        self::$pdo = new PDO('sqlite::memory:');
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        self::$pdo->exec("
            CREATE TABLE agences (
                id  INTEGER PRIMARY KEY AUTOINCREMENT,
                nom TEXT NOT NULL
            )
        ");

        self::$pdo->exec("
            CREATE TABLE utilisateurs (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                nom          TEXT,
                prenom       TEXT,
                telephone    TEXT,
                email        TEXT,
                mot_de_passe TEXT,
                role         TEXT DEFAULT 'user'
            )
        ");

        self::$pdo->exec("
            CREATE TABLE trajets (
                id                   INTEGER PRIMARY KEY AUTOINCREMENT,
                agence_depart_id     INTEGER NOT NULL,
                agence_arrivee_id    INTEGER NOT NULL,
                gdh_depart           TEXT NOT NULL,
                gdh_arrivee          TEXT NOT NULL,
                places_totales       INTEGER NOT NULL,
                places_disponibles   INTEGER NOT NULL,
                utilisateur_id       INTEGER NOT NULL
            )
        ");

        // Données de référence
        self::$pdo->exec("INSERT INTO agences (nom) VALUES ('Paris'), ('Lyon')");
        self::$pdo->exec("
            INSERT INTO utilisateurs (nom, prenom, telephone, email, mot_de_passe)
            VALUES ('Martin', 'Alexandre', '0612345678', 'a@b.fr', 'hash')
        ");
    }

    /**
     * Vide la table trajets avant chaque test.
     */
    protected function setUp(): void
    {
        self::$pdo->exec("DELETE FROM trajets");

        $dbInstance = $this->createMock(Database::class);
        $dbInstance->method('getPdo')->willReturn(self::$pdo);

        $reflection = new \ReflectionClass(Database::class);
        $property   = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, $dbInstance);
    }

    /**
     * Retourne un jeu de données valide pour un trajet.
     *
     * @return array<string,mixed>
     */
    private function validTrajetData(): array
    {
        return [
            'agence_depart_id'  => 1,
            'agence_arrivee_id' => 2,
            'gdh_depart'        => '2030-01-10 08:00:00',
            'gdh_arrivee'       => '2030-01-10 10:00:00',
            'places_totales'    => 3,
            'utilisateur_id'    => 1,
        ];
    }

    /**
     * Vérifie qu'un trajet peut être créé.
     */
    public function testCreateTrajet(): void
    {
        $model  = new TrajetModel();
        $result = $model->create($this->validTrajetData());

        $this->assertTrue($result);

        $trajets = $model->findAll();
        $this->assertCount(1, $trajets);
    }

    /**
     * Vérifie que le nombre de places disponibles est initialisé
     * au nombre de places totales lors de la création.
     */
    public function testPlacesDisponiblesEgalesPlacesTotalesALaCreation(): void
    {
        $model = new TrajetModel();
        $model->create($this->validTrajetData());

        $trajets = $model->findAll();
        $this->assertEquals(3, (int) $trajets[0]['places_totales']);
        $this->assertEquals(3, (int) $trajets[0]['places_disponibles']);
    }

    /**
     * Vérifie qu'un trajet peut être modifié.
     */
    public function testUpdateTrajet(): void
    {
        $model = new TrajetModel();
        $model->create($this->validTrajetData());

        $trajets = $model->findAll();
        $id      = (int) $trajets[0]['id'];

        $updateData = [
            'agence_depart_id'   => 2,
            'agence_arrivee_id'  => 1,
            'gdh_depart'         => '2030-02-01 09:00:00',
            'gdh_arrivee'        => '2030-02-01 11:00:00',
            'places_totales'     => 4,
            'places_disponibles' => 2,
        ];

        $result = $model->update($id, $updateData);
        $this->assertTrue($result);

        $updated = $model->find($id);
        $this->assertIsArray($updated);
        $this->assertEquals(4, (int) $updated['places_totales']);
        $this->assertEquals(2, (int) $updated['places_disponibles']);
        $this->assertEquals(2, (int) $updated['agence_depart_id']);
    }

    /**
     * Vérifie qu'un trajet peut être supprimé.
     */
    public function testDeleteTrajet(): void
    {
        $model = new TrajetModel();
        $model->create($this->validTrajetData());

        $trajets = $model->findAll();
        $id      = (int) $trajets[0]['id'];

        $result = $model->delete($id);
        $this->assertTrue($result);

        $deleted = $model->find($id);
        $this->assertFalse($deleted);
    }
}
