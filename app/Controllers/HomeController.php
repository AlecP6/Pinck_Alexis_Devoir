<?php

namespace App\Controllers;

use App\Models\TrajetModel;

/**
 * Contrôleur de la page d'accueil.
 *
 * Affiche la liste des trajets disponibles, adaptée selon
 * l'état de connexion de l'utilisateur.
 */
class HomeController extends Controller
{
    /** @var TrajetModel Modèle des trajets */
    private TrajetModel $trajetModel;

    /**
     * Initialise le contrôleur avec le modèle des trajets.
     */
    public function __construct()
    {
        $this->trajetModel = new TrajetModel();
    }

    /**
     * Affiche la page d'accueil.
     *
     * - Visiteur non connecté : liste publique sans coordonnées de contact.
     * - Utilisateur connecté : liste enrichie avec boutons d'action.
     *
     * @return void
     */
    public function index(): void
    {
        if ($this->isLoggedIn()) {
            $trajets = $this->trajetModel->findAvailableWithAuthor();
        } else {
            $trajets = $this->trajetModel->findAvailable();
        }

        $this->render('home/index', [
            'trajets'    => $trajets,
            'user'       => $_SESSION['user'] ?? null,
            'isLoggedIn' => $this->isLoggedIn(),
            'isAdmin'    => $this->isAdmin(),
        ]);
    }
}
