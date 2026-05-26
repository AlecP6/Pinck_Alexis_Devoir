-- ============================================================
-- Script de création de la base de données
-- Application : Touche pas au klaxon (covoiturage inter-sites)
-- ============================================================

CREATE DATABASE IF NOT EXISTS covoiturage
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE covoiturage;

-- ------------------------------------------------------------
-- Table des agences (villes)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS agences (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom      VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Table des utilisateurs (extraits du SI RH)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom        VARCHAR(100)  NOT NULL,
    prenom     VARCHAR(100)  NOT NULL,
    telephone  VARCHAR(20)   NOT NULL,
    email      VARCHAR(255)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role       ENUM('user', 'admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Table des trajets
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS trajets (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    agence_depart_id     INT UNSIGNED NOT NULL,
    agence_arrivee_id    INT UNSIGNED NOT NULL,
    gdh_depart           DATETIME NOT NULL,
    gdh_arrivee          DATETIME NOT NULL,
    places_totales       TINYINT UNSIGNED NOT NULL,
    places_disponibles   TINYINT UNSIGNED NOT NULL,
    utilisateur_id       INT UNSIGNED NOT NULL,
    CONSTRAINT fk_trajet_depart   FOREIGN KEY (agence_depart_id)  REFERENCES agences(id),
    CONSTRAINT fk_trajet_arrivee  FOREIGN KEY (agence_arrivee_id) REFERENCES agences(id),
    CONSTRAINT fk_trajet_user     FOREIGN KEY (utilisateur_id)    REFERENCES utilisateurs(id)
        ON DELETE CASCADE,
    CONSTRAINT chk_agences_differentes CHECK (agence_depart_id <> agence_arrivee_id),
    CONSTRAINT chk_places           CHECK (places_disponibles <= places_totales),
    CONSTRAINT chk_dates            CHECK (gdh_arrivee > gdh_depart)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
