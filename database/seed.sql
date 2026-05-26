-- ============================================================
-- Script d'alimentation de la base de données (jeu d'essais)
-- Application : Touche pas au klaxon
-- ============================================================

USE covoiturage;

-- ------------------------------------------------------------
-- Agences (villes)
-- ------------------------------------------------------------
INSERT INTO agences (nom) VALUES
    ('Paris'),
    ('Lyon'),
    ('Marseille'),
    ('Toulouse'),
    ('Nice'),
    ('Nantes'),
    ('Strasbourg'),
    ('Montpellier'),
    ('Bordeaux'),
    ('Lille'),
    ('Rennes'),
    ('Reims');

-- ------------------------------------------------------------
-- Utilisateurs
-- Les mots de passe sont hashés avec password_hash($password, PASSWORD_BCRYPT)
-- Mot de passe par défaut : Prénom123! (ex: Alexandre123!)
-- Le compte admin a l'email: admin@covoiturage.fr / Admin1234!
-- ------------------------------------------------------------
INSERT INTO utilisateurs (nom, prenom, telephone, email, mot_de_passe, role) VALUES
    ('Admin', 'Admin', '0100000000', 'admin@covoiturage.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
    ('Martin',    'Alexandre', '0612345678', 'alexandre.martin@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Dubois',    'Sophie',    '0698765432', 'sophie.dubois@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Bernard',   'Julien',    '0622446688', 'julien.bernard@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Moreau',    'Camille',   '0611223344', 'camille.moreau@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Lefèvre',   'Lucie',     '0777889900', 'lucie.lefevre@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Leroy',     'Thomas',    '0655443322', 'thomas.leroy@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Roux',      'Chloé',     '0633221199', 'chloe.roux@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Petit',     'Maxime',    '0766778899', 'maxime.petit@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Garnier',   'Laura',     '0688776655', 'laura.garnier@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Dupuis',    'Antoine',   '0744556677', 'antoine.dupuis@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Lefebvre',  'Emma',      '0699887766', 'emma.lefebvre@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Fontaine',  'Louis',     '0655667788', 'louis.fontaine@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Chevalier', 'Clara',     '0788990011', 'clara.chevalier@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Robin',     'Nicolas',   '0644332211', 'nicolas.robin@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Gauthier',  'Marine',    '0677889922', 'marine.gauthier@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Fournier',  'Pierre',    '0722334455', 'pierre.fournier@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Girard',    'Sarah',     '0688665544', 'sarah.girard@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Lambert',   'Hugo',      '0611223366', 'hugo.lambert@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Masson',    'Julie',     '0733445566', 'julie.masson@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
    ('Henry',     'Arthur',    '0666554433', 'arthur.henry@email.fr',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Remarque : le hash '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
-- correspond au mot de passe "password" (utilisé par défaut dans les seeds Laravel).
-- Pour un environnement de production, générez des hashes avec password_hash().

-- ------------------------------------------------------------
-- Trajets de démonstration (dates futures)
-- ------------------------------------------------------------
INSERT INTO trajets (agence_depart_id, agence_arrivee_id, gdh_depart, gdh_arrivee, places_totales, places_disponibles, utilisateur_id) VALUES
    (1, 2, '2026-06-02 07:30:00', '2026-06-02 09:45:00', 4, 3, 2),
    (2, 1, '2026-06-02 08:00:00', '2026-06-02 10:15:00', 3, 2, 3),
    (1, 3, '2026-06-03 06:00:00', '2026-06-03 10:30:00', 5, 4, 4),
    (3, 1, '2026-06-03 14:00:00', '2026-06-03 18:30:00', 4, 1, 5),
    (1, 6, '2026-06-04 07:00:00', '2026-06-04 09:30:00', 3, 3, 6),
    (6, 1, '2026-06-04 17:00:00', '2026-06-04 19:30:00', 3, 2, 7),
    (2, 4, '2026-06-05 08:30:00', '2026-06-05 11:00:00', 4, 4, 8),
    (1, 7, '2026-06-06 06:30:00', '2026-06-06 12:00:00', 5, 3, 9),
    (10, 1, '2026-06-06 07:00:00', '2026-06-06 09:00:00', 4, 2, 10),
    (1, 9, '2026-06-07 09:00:00', '2026-06-07 12:00:00', 3, 1, 11),
    (4, 2, '2026-06-08 07:00:00', '2026-06-08 09:30:00', 4, 3, 12),
    (1, 5, '2026-06-09 08:00:00', '2026-06-09 12:00:00', 3, 2, 13),
    (8, 1, '2026-06-10 06:00:00', '2026-06-10 09:00:00', 4, 4, 14),
    (1, 11, '2026-06-11 07:30:00', '2026-06-11 10:00:00', 5, 3, 15),
    (11, 1, '2026-06-11 17:00:00', '2026-06-11 19:30:00', 5, 2, 16);
