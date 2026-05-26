<?php
/**
 * Vue : formulaire de modification d'un trajet.
 *
 * Variables attendues : $trajet (array), $agences (array), $user (array)
 */
?>
<h1 class="h2 mb-4">Modifier un trajet</h1>

<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="/trajet/<?= (int) $trajet['id'] ?>/update" novalidate>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="agence_depart_id" class="form-label">Agence de départ <span class="text-danger">*</span></label>
                    <select name="agence_depart_id" id="agence_depart_id" class="form-select" required>
                        <option value="">— Sélectionner —</option>
                        <?php foreach ($agences as $agence): ?>
                            <option value="<?= (int) $agence['id'] ?>"
                                <?= (int) $agence['id'] === (int) $trajet['agence_depart_id'] ? 'selected' : '' ?>
                            >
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
                            <option value="<?= (int) $agence['id'] ?>"
                                <?= (int) $agence['id'] === (int) $trajet['agence_arrivee_id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($agence['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="gdh_depart" class="form-label">Date &amp; heure de départ <span class="text-danger">*</span></label>
                    <input
                        type="datetime-local"
                        class="form-control"
                        id="gdh_depart"
                        name="gdh_depart"
                        value="<?= date('Y-m-d\TH:i', strtotime($trajet['gdh_depart'])) ?>"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="gdh_arrivee" class="form-label">Date &amp; heure d'arrivée <span class="text-danger">*</span></label>
                    <input
                        type="datetime-local"
                        class="form-control"
                        id="gdh_arrivee"
                        name="gdh_arrivee"
                        value="<?= date('Y-m-d\TH:i', strtotime($trajet['gdh_arrivee'])) ?>"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label for="places_totales" class="form-label">Places totales <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        class="form-control"
                        id="places_totales"
                        name="places_totales"
                        value="<?= (int) $trajet['places_totales'] ?>"
                        min="1"
                        max="9"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label for="places_disponibles" class="form-label">Places disponibles <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        class="form-control"
                        id="places_disponibles"
                        name="places_disponibles"
                        value="<?= (int) $trajet['places_disponibles'] ?>"
                        min="0"
                        max="9"
                        required
                    >
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Enregistrer</button>
                <a href="/" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
