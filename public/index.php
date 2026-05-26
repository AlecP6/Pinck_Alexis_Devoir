<?php

/**
 * Point d'entrée unique de l'application (Front Controller).
 *
 * Toutes les requêtes HTTP sont redirigées ici par le serveur web
 * (voir public/.htaccess ou la configuration PHP built-in server).
 *
 * Rôle :
 * - Démarre la session,
 * - Charge l'autoloader Composer,
 * - Configure la timezone,
 * - Définit les routes via izniburak/router,
 * - Dispatch la requête courante.
 */

declare(strict_types=1);

// Démarrage de la session avant toute sortie
session_start();

// Autoloader PSR-4 généré par Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Configuration générale
$appConfig = require __DIR__ . '/../config/app.php';
date_default_timezone_set($appConfig['timezone']);

use Izniburak\Router\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\TrajetController;
use App\Controllers\AdminController;

// Instanciation du routeur
$router = new Router();

// ----------------------------------------------------------------
// Routes publiques
// ----------------------------------------------------------------

/** Page d'accueil */
$router->get('/', function () {
    (new HomeController())->index();
});

/** Formulaire de connexion */
$router->get('/login', function () {
    (new AuthController())->showLogin();
});

/** Traitement du formulaire de connexion */
$router->post('/login', function () {
    (new AuthController())->login();
});

/** Déconnexion */
$router->get('/logout', function () {
    (new AuthController())->logout();
});

// ----------------------------------------------------------------
// Routes utilisateur connecté — Trajets
// ----------------------------------------------------------------

/** Formulaire de création d'un trajet */
$router->get('/trajet/create', function () {
    (new TrajetController())->showCreate();
});

/** Traitement de la création d'un trajet */
$router->post('/trajet/create', function () {
    (new TrajetController())->create();
});

/** Formulaire de modification d'un trajet */
$router->get('/trajet/:id/edit', function (int $id) {
    (new TrajetController())->showEdit($id);
});

/** Traitement de la modification d'un trajet */
$router->post('/trajet/:id/update', function (int $id) {
    (new TrajetController())->update($id);
});

/** Suppression d'un trajet */
$router->post('/trajet/:id/delete', function (int $id) {
    (new TrajetController())->delete($id);
});

// ----------------------------------------------------------------
// Routes administrateur
// ----------------------------------------------------------------

/** Tableau de bord */
$router->get('/admin', function () {
    (new AdminController())->dashboard();
});

/** Liste des utilisateurs */
$router->get('/admin/users', function () {
    (new AdminController())->users();
});

/** Liste des agences */
$router->get('/admin/agences', function () {
    (new AdminController())->agences();
});

/** Formulaire de création d'une agence */
$router->get('/admin/agences/create', function () {
    (new AdminController())->showCreateAgence();
});

/** Traitement de la création d'une agence */
$router->post('/admin/agences/create', function () {
    (new AdminController())->createAgence();
});

/** Formulaire de modification d'une agence */
$router->get('/admin/agences/:id/edit', function (int $id) {
    (new AdminController())->showEditAgence($id);
});

/** Traitement de la modification d'une agence */
$router->post('/admin/agences/:id/update', function (int $id) {
    (new AdminController())->updateAgence($id);
});

/** Suppression d'une agence */
$router->post('/admin/agences/:id/delete', function (int $id) {
    (new AdminController())->deleteAgence($id);
});

/** Liste de tous les trajets (admin) */
$router->get('/admin/trajets', function () {
    (new AdminController())->trajets();
});

/** Suppression d'un trajet (admin) */
$router->post('/admin/trajets/:id/delete', function (int $id) {
    (new AdminController())->deleteTrajet($id);
});

// ----------------------------------------------------------------
// Dispatch
// ----------------------------------------------------------------
$router->run();
