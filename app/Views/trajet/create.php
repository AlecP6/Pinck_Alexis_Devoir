<?php
/**
 * Vue : formulaire de création d'un trajet.
 *
 * Les informations personnelles de l'auteur sont pré-renseignées et non modifiables.
 * Variables attendues : $agences (array), $user (array)
 */
?>
<h1 class="h2 mb-4">Proposer un trajet</h1>

<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="/trajet/create" novalidate>

            <!-- Informations de contact (lecture seule) -->
            <fieldset class="mb-4">
                <legend class="h5 mb-3">Vos informations de contact</legend>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Prénom &amp; Nom</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>"
                            readonly
                        >
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Téléphone</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($user['telephone']) ?>"
                            readonly
                        >
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            value="<?= htmlspecialchars($user['email']) ?>"
                            readonly
                        >
                    </div>
                </div>
            </fieldset>

            <!-- Détails du trajet -->
            <fieldset class="mb-4">
                <legend class="h5 mb-3">Détails du trajet</legend>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="agence_depart_id" class="form-label">Agence de départ <span class="text-danger">*</span></label>
                        <select name="agence_depart_id" id="agence_depart_id" class="form-select" required>
                            <option value="">— Sélectionner —</option>
                            <?php foreach ($agences as $agence): ?>
                                <option value="<?= (int) $agence['id'] ?>">
                                    <?= htmlspecialchars($agence['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="agence_arrivee_id" class="form-label">Agence d'arrivée <span class="text-danger">*</span></label>
                        <select name="agence_arrivee_id" id="agence_arrivee_id" class="form-select" required>
                            <option value="">— Sélectionner —</option>
                            <?php foreach ($agences as $agence): ?>
                                <option value="<?= (int) $agence['id'] ?>">
                                    <?= htmlspecialchars($agence['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="gdh_depart" class="form-label">Date &amp; heure de départ <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="gdh_depart" name="gdh_depart" required>
                    </div>

                    <div class="col-md-6">
                        <label for="gdh_arrivee" class="form-label">Date &amp; heure d'arrivée <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="gdh_arrivee" name="gdh_arrivee" required>
                    </div>

                    <div class="col-md-4">
                        <label for="places_totales" class="form-label">Nombre de places <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            class="form-control"
                            id="places_totales"
                            name="places_totales"
                            min="1"
                            max="9"
                            required
                        >
                    </div>
                </div>
            </fieldset>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Créer le trajet</button>
                <a href="/" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
