<?php
/**
 * Header de l'application.
 *
 * Trois variantes selon le rôle de l'utilisateur :
 * - Visiteur non connecté : nom de l'app + bouton Connexion
 * - Utilisateur connecté  : nom de l'app + Créer un trajet + nom + Déconnexion
 * - Administrateur        : nom de l'app (lien dashboard) + menu + Déconnexion
 *
 * Variables attendues depuis la vue : $isLoggedIn (bool), $isAdmin (bool), $user (array|null)
 */
?>
<header>
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <?php if ($isAdmin): ?>
                <a class="navbar-brand fw-bold" href="/admin">Touche pas au klaxon</a>
            <?php else: ?>
                <span class="navbar-brand fw-bold">Touche pas au klaxon</span>
            <?php endif; ?>

            <div class="ms-auto d-flex align-items-center gap-2">

                <?php if ($isAdmin): ?>
                    <!-- Menu administrateur -->
                    <a href="/admin/users"   class="btn btn-secondary btn-sm">Utilisateurs</a>
                    <a href="/admin/agences" class="btn btn-secondary btn-sm">Agences</a>
                    <a href="/admin/trajets" class="btn btn-secondary btn-sm">Trajets</a>
                    <span class="text-body-secondary small">
                        Bonjour <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                    </span>
                    <a href="/logout" class="btn btn-dark btn-sm">Déconnexion</a>

                <?php elseif ($isLoggedIn): ?>
                    <!-- Menu utilisateur connecté -->
                    <a href="/trajet/create" class="btn btn-dark btn-sm">Créer un trajet</a>
                    <span class="text-body-secondary small">
                        Bonjour <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                    </span>
                    <a href="/logout" class="btn btn-dark btn-sm">Déconnexion</a>

                <?php else: ?>
                    <!-- Visiteur non connecté -->
                    <a href="/login" class="btn btn-dark btn-sm">Connexion</a>
                <?php endif; ?>

            </div>
        </div>
    </nav>
</header>
