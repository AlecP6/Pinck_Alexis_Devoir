<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Contrôleur d'authentification.
 *
 * Gère l'affichage du formulaire de connexion, la vérification
 * des identifiants et la déconnexion de l'utilisateur.
 */
class AuthController extends Controller
{
    /** @var UserModel Modèle des utilisateurs */
    private UserModel $userModel;

    /**
     * Initialise le contrôleur avec le modèle des utilisateurs.
     */
    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Affiche le formulaire de connexion.
     *
     * Redirige vers l'accueil si l'utilisateur est déjà connecté.
     *
     * @return void
     */
    public function showLogin(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $this->render('auth/login', [
            'isLoggedIn' => false,
            'isAdmin'    => false,
            'user'       => null,
        ]);
    }

    /**
     * Traite le formulaire de connexion.
     *
     * Vérifie les identifiants, initialise la session et redirige
     * selon le rôle de l'utilisateur (admin → tableau de bord, user → accueil).
     *
     * @return void
     */
    public function login(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->setFlash('Veuillez renseigner tous les champs.', 'danger');
            $this->redirect('/login');
        }

        $user = $this->userModel->authenticate($email, $password);

        if ($user === false) {
            $this->setFlash('Email ou mot de passe incorrect.', 'danger');
            $this->redirect('/login');
        }

        $_SESSION['user'] = [
            'id'        => $user['id'],
            'nom'       => $user['nom'],
            'prenom'    => $user['prenom'],
            'email'     => $user['email'],
            'telephone' => $user['telephone'],
            'role'      => $user['role'],
        ];

        if ($user['role'] === 'admin') {
            $this->redirect('/admin');
        } else {
            $this->redirect('/');
        }
    }

    /**
     * Déconnecte l'utilisateur en détruisant la session.
     *
     * @return void
     */
    public function logout(): void
    {
        session_destroy();
        $this->redirect('/');
    }
}
