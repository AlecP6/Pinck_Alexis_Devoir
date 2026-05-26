<?php

namespace App\Controllers;

/**
 * Contrôleur de base abstrait.
 *
 * Fournit des méthodes utilitaires partagées par tous les contrôleurs :
 * rendu de vues, redirections, gestion des messages flash et de la session.
 */
abstract class Controller
{
    /**
     * Rend une vue en injectant les données et le layout.
     *
     * @param  string              $view    Chemin relatif de la vue (ex: 'home/index').
     * @param  array<string,mixed> $data    Variables à extraire dans la vue.
     * @param  string              $layout  Layout à utiliser (défaut : 'main').
     * @return void
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);

        $viewPath = __DIR__ . '/../Views/' . $view . '.php';

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layout/' . $layout . '.php';
    }

    /**
     * Effectue une redirection HTTP vers l'URL spécifiée.
     *
     * @param  string $url URL de destination.
     * @return never
     */
    protected function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Définit un message flash qui sera affiché à la prochaine requête.
     *
     * @param  string $message Texte du message.
     * @param  string $type    Type Bootstrap : 'success', 'danger', 'warning', 'info'.
     * @return void
     */
    protected function setFlash(string $message, string $type = 'success'): void
    {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    }

    /**
     * Récupère et efface le message flash courant.
     *
     * @return array<string,string>|null Tableau avec 'message' et 'type', ou null.
     */
    public static function getFlash(): ?array
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);

            return $flash;
        }

        return null;
    }

    /**
     * Vérifie si l'utilisateur est connecté.
     *
     * @return bool
     */
    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user']);
    }

    /**
     * Vérifie si l'utilisateur connecté est administrateur.
     *
     * @return bool
     */
    protected function isAdmin(): bool
    {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    }

    /**
     * Redirige vers la page de connexion si l'utilisateur n'est pas connecté.
     *
     * @return void
     */
    protected function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    /**
     * Redirige vers l'accueil si l'utilisateur n'est pas administrateur.
     *
     * @return void
     */
    protected function requireAdmin(): void
    {
        if (!$this->isAdmin()) {
            $this->redirect('/');
        }
    }
}
