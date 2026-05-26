<?php
/**
 * Vue : liste de tous les trajets pour l'administrateur.
 *
 * Variables attendues : $trajets (array)
 */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Trajets</h1>
</div>

<?php if (empty($trajets)): ?>
    <p class="text-muted">Aucun trajet enregistré.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Départ</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Destination</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Places</th>
                    <th>Auteur</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trajets as $trajet): ?>
                    <tr>
                        <td><?= htmlspecialchars($trajet['depart_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($trajet['gdh_depart'])) ?></td>
                        <td><?= date('H:i', strtotime($trajet['gdh_depart'])) ?></td>
                        <td><?= htmlspecialchars($trajet['arrivee_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($trajet['gdh_arrivee'])) ?></td>
                        <td><?= date('H:i', strtotime($trajet['gdh_arrivee'])) ?></td>
                        <td>
                            <?= (int) $trajet['places_disponibles'] ?>/<?= (int) $trajet['places_totales'] ?>
                        </td>
                        <td><?= htmlspecialchars($trajet['auteur_prenom'] . ' ' . $trajet['auteur_nom']) ?></td>
                        <td class="text-nowrap">
                            <a href="/trajet/<?= (int) $trajet['id'] ?>/edit"
                               class="btn btn-sm btn-outline-secondary" title="Modifier">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form method="POST"
                                  action="/admin/trajets/<?= (int) $trajet['id'] ?>/delete"
                                  class="d-inline"
                                  onsubmit="return confirm('Supprimer ce trajet ?')">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
