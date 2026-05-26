<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AgenceModel;
use App\Models\TrajetModel;

/**
 * Contrôleur du tableau de bord administrateur.
 *
 * Permet la gestion complète des utilisateurs, des agences et des trajets.
 * Toutes les actions de ce contrôleur sont protégées : seul l'administrateur
 * peut y accéder.
 */
class AdminController extends Controller
{
    /** @var UserModel Modèle des utilisateurs */
    private UserModel $userModel;

    /** @var AgenceModel Modèle des agences */
    private AgenceModel $agenceModel;

    /** @var TrajetModel Modèle des trajets */
    private TrajetModel $trajetModel;

    /**
     * Initialise le contrôleur avec les trois modèles nécessaires.
     */
    public function __construct()
    {
        $this->userModel   = new UserModel();
        $this->agenceModel = new AgenceModel();
        $this->trajetModel = new TrajetModel();
    }

    // =========================================================
    // Tableau de bord
    // =========================================================

    /**
     * Affiche le tableau de bord de l'administrateur.
     *
     * @return void
     */
    public function dashboard(): void
    {
        $this->requireAdmin();

        $this->render('admin/dashboard', [
            'user'       => $_SESSION['user'],
            'isLoggedIn' => true,
            'isAdmin'    => true,
            'nbUsers'    => count($this->userModel->findAll()),
            'nbAgences'  => count($this->agenceModel->findAll()),
            'nbTrajets'  => count($this->trajetModel->findAllWithDetails()),
        ]);
    }

    // =========================================================
    // Utilisateurs (consultation uniquement)
    // =========================================================

    /**
     * Liste tous les utilisateurs.
     *
     * @return void
     */
    public function users(): void
    {
        $this->requireAdmin();

        $this->render('admin/users', [
            'users'      => $this->userModel->findAll(),
            'user'       => $_SESSION['user'],
            'isLoggedIn' => true,
            'isAdmin'    => true,
        ]);
    }

    // =========================================================
    // Agences
    // =========================================================

    /**
     * Liste toutes les agences.
     *
     * @return void
     */
    public function agences(): void
    {
        $this->requireAdmin();

        $this->render('admin/agences', [
            'agences'    => $this->agenceModel->findAll(),
            'user'       => $_SESSION['user'],
            'isLoggedIn' => true,
            'isAdmin'    => true,
        ]);
    }

    /**
     * Affiche le formulaire de création d'une agence.
     *
     * @return void
     */
    public function showCreateAgence(): void
    {
        $this->requireAdmin();

        $this->render('admin/agence_form', [
            'agence'     => null,
            'user'       => $_SESSION['user'],
            'isLoggedIn' => true,
            'isAdmin'    => true,
        ]);
    }

    /**
     * Traite la création d'une nouvelle agence.
     *
     * @return void
     */
    public function createAgence(): void
    {
        $this->requireAdmin();

        $nom = trim($_POST['nom'] ?? '');

        if (empty($nom)) {
            $this->setFlash('Le nom de l\'agence est obligatoire.', 'danger');
            $this->redirect('/admin/agences/create');
        }

        if ($this->agenceModel->existsByNom($nom)) {
            $this->setFlash('Une agence avec ce nom existe déjà.', 'danger');
            $this->redirect('/admin/agences/create');
        }

        if ($this->agenceModel->create($nom)) {
            $this->setFlash('L\'agence a été créée.', 'success');
        } else {
            $this->setFlash('Une erreur est survenue lors de la création de l\'agence.', 'danger');
        }

        $this->redirect('/admin/agences');
    }

    /**
     * Affiche le formulaire de modification d'une agence.
     *
     * @param  int $id Identifiant de l'agence à modifier.
     * @return void
     */
    public function showEditAgence(int $id): void
    {
        $this->requireAdmin();

        $agence = $this->agenceModel->find($id);

        if ($agence === false) {
            $this->setFlash('Agence introuvable.', 'danger');
            $this->redirect('/admin/agences');
        }

        $this->render('admin/agence_form', [
            'agence'     => $agence,
            'user'       => $_SESSION['user'],
            'isLoggedIn' => true,
            'isAdmin'    => true,
        ]);
    }

    /**
     * Traite la modification d'une agence existante.
     *
     * @param  int $id Identifiant de l'agence à modifier.
     * @return void
     */
    public function updateAgence(int $id): void
    {
        $this->requireAdmin();

        $nom = trim($_POST['nom'] ?? '');

        if (empty($nom)) {
            $this->setFlash('Le nom de l\'agence est obligatoire.', 'danger');
            $this->redirect('/admin/agences/' . $id . '/edit');
        }

        if ($this->agenceModel->existsByNom($nom, $id)) {
            $this->setFlash('Une agence avec ce nom existe déjà.', 'danger');
            $this->redirect('/admin/agences/' . $id . '/edit');
        }

        if ($this->agenceModel->update($id, $nom)) {
            $this->setFlash('L\'agence a été modifiée.', 'success');
        } else {
            $this->setFlash('Une erreur est survenue lors de la modification.', 'danger');
        }

        $this->redirect('/admin/agences');
    }

    /**
     * Supprime une agence.
     *
     * @param  int $id Identifiant de l'agence à supprimer.
     * @return void
     */
    public function deleteAgence(int $id): void
    {
        $this->requireAdmin();

        if ($this->agenceModel->delete($id)) {
            $this->setFlash('L\'agence a été supprimée.', 'success');
        } else {
            $this->setFlash('Une erreur est survenue lors de la suppression.', 'danger');
        }

        $this->redirect('/admin/agences');
    }

    // =========================================================
    // Trajets
    // =========================================================

    /**
     * Liste tous les trajets (sans filtre de date ni de places).
     *
     * @return void
     */
    public function trajets(): void
    {
        $this->requireAdmin();

        $this->render('admin/trajets', [
            'trajets'    => $this->trajetModel->findAllWithDetails(),
            'user'       => $_SESSION['user'],
            'isLoggedIn' => true,
            'isAdmin'    => true,
        ]);
    }

    /**
     * Supprime un trajet (action réservée à l'administrateur).
     *
     * @param  int $id Identifiant du trajet à supprimer.
     * @return void
     */
    public function deleteTrajet(int $id): void
    {
        $this->requireAdmin();

        if ($this->trajetModel->delete($id)) {
            $this->setFlash('Le trajet a été supprimé.', 'success');
        } else {
            $this->setFlash('Une erreur est survenue lors de la suppression.', 'danger');
        }

        $this->redirect('/admin/trajets');
    }
}
