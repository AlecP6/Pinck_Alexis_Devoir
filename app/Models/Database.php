<?php

namespace App\Models;

use PDO;
use PDOException;

/**
 * Classe singleton gérant la connexion PDO à la base de données.
 *
 * Utilise le pattern Singleton afin que la connexion ne soit
 * instanciée qu'une seule fois pendant le cycle de vie de la requête.
 */
class Database
{
    /** @var Database|null Instance unique */
    private static ?Database $instance = null;

    /** @var PDO Connexion PDO */
    private PDO $pdo;

    /**
     * Constructeur privé : initialise la connexion PDO.
     *
     * @param array<string,string> $config Tableau de configuration (host, dbname, charset, username, password).
     * @throws PDOException En cas d'échec de connexion.
     */
    private function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['dbname'],
            $config['charset']
        );

        $this->pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    /**
     * Retourne l'instance unique et crée la connexion si nécessaire.
     *
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';
            self::$instance = new self($config);
        }

        return self::$instance;
    }

    /**
     * Retourne l'objet PDO sous-jacent.
     *
     * @return PDO
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }
}
