<?php
/**
 * Vue : tableau de bord administrateur.
 *
 * Variables attendues : $nbUsers (int), $nbAgences (int), $nbTrajets (int)
 */
?>
<h1 class="h2 mb-4">Tableau de bord</h1>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body py-4">
                <h2 class="display-5 fw-bold"><?= (int) $nbUsers ?></h2>
                <p class="card-text text-muted">Utilisateurs</p>
                <a href="/admin/users" class="btn btn-secondary btn-sm">Voir la liste</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body py-4">
                <h2 class="display-5 fw-bold"><?= (int) $nbAgences ?></h2>
                <p class="card-text text-muted">Agences</p>
                <a href="/admin/agences" class="btn btn-secondary btn-sm">Gérer</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body py-4">
                <h2 class="display-5 fw-bold"><?= (int) $nbTrajets ?></h2>
                <p class="card-text text-muted">Trajets</p>
                <a href="/admin/trajets" class="btn btn-secondary btn-sm">Voir la liste</a>
            </div>
        </div>
    </div>
</div>
