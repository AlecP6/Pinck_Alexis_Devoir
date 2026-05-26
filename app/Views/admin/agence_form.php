<?php
/**
 * Vue : formulaire de création / modification d'une agence.
 *
 * Variables attendues : $agence (array|null) — null pour la création.
 */
$isEdit = $agence !== null;
$action = $isEdit
    ? '/admin/agences/' . (int) $agence['id'] . '/update'
    : '/admin/agences/create';
?>
<h1 class="h2 mb-4">
    <?= $isEdit ? 'Modifier l\'agence' : 'Ajouter une agence' ?>
</h1>

<div class="row">
    <div class="col-md-5">
        <form method="POST" action="<?= $action ?>" novalidate>
            <div class="mb-3">
                <label for="nom" class="form-label">Nom de l'agence <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control"
                    id="nom"
                    name="nom"
                    value="<?= $isEdit ? htmlspecialchars($agence['nom']) : '' ?>"
                    required
                    maxlength="100"
                >
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">
                    <?= $isEdit ? 'Enregistrer' : 'Créer' ?>
                </button>
                <a href="/admin/agences" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
