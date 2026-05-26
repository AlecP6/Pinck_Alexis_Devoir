<?php
/**
 * Vue : formulaire de connexion.
 */
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="h3 mb-4">Connexion</h1>

        <form method="POST" action="/login" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    placeholder="prenom.nom@email.fr"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-dark">Se connecter</button>
            </div>
        </form>
    </div>
</div>
