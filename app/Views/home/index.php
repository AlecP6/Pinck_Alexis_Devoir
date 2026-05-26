<?php
/**
 * Vue : page d'accueil — liste des trajets disponibles.
 *
 * Affichage adapté selon l'état de connexion :
 * - Visiteur : tableau sans boutons d'action ni coordonnées.
 * - Utilisateur connecté : bouton de détails (modal), modification et suppression (si auteur).
 *
 * Variables attendues : $trajets (array), $isLoggedIn (bool), $isAdmin (bool), $user (array|null)
 */
?>

<?php if (!$isLoggedIn): ?>
    <p class="text-muted fst-italic mb-3">
        Pour obtenir plus d'informations sur un trajet, veuillez vous connecter
    </p>
<?php endif; ?>

<h1 class="h2 mb-4">Trajets proposés</h1>

<?php if (empty($trajets)): ?>
    <p class="text-muted">Aucun trajet disponible pour le moment.</p>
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
                    <?php if ($isLoggedIn): ?>
                        <th></th>
                    <?php endif; ?>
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
                        <td><?= (int) $trajet['places_disponibles'] ?></td>

                        <?php if ($isLoggedIn): ?>
                            <td class="text-nowrap">
                                <!-- Bouton détails (modal) -->
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Détails"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTrajet"
                                    data-auteur="<?= htmlspecialchars($trajet['auteur_prenom'] . ' ' . $trajet['auteur_nom']) ?>"
                                    data-telephone="<?= htmlspecialchars($trajet['auteur_telephone']) ?>"
                                    data-email="<?= htmlspecialchars($trajet['auteur_email']) ?>"
                                    data-places="<?= (int) $trajet['places_totales'] ?>"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                                <?php
                                $isOwner = isset($user) && (int) $trajet['utilisateur_id'] === (int) $user['id'];
                                if ($isOwner || $isAdmin):
                                ?>
                                    <!-- Bouton modifier -->
                                    <a
                                        href="/trajet/<?= (int) $trajet['id'] ?>/edit"
                                        class="btn btn-sm btn-outline-secondary"
                                        title="Modifier"
                                    ><i class="bi bi-pencil-square"></i></a>

                                    <!-- Bouton supprimer -->
                                    <form
                                        method="POST"
                                        action="/trajet/<?= (int) $trajet['id'] ?>/delete"
                                        class="d-inline"
                                        onsubmit="return confirm('Supprimer ce trajet ?')"
                                    >
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($isLoggedIn): ?>
        <!-- Fenêtre modale des détails d'un trajet -->
        <div class="modal fade" id="modalTrajet" tabindex="-1" aria-labelledby="modalTrajetLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header border-0 pb-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body pt-2">
                        <p><strong>Auteur :</strong> <span id="modalAuteur"></span></p>
                        <p><strong>Téléphone :</strong> <span id="modalTelephone"></span></p>
                        <p><strong>Email :</strong> <span id="modalEmail"></span></p>
                        <p><strong>Nombre total de places :</strong> <span id="modalPlaces"></span></p>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.getElementById('modalTrajet').addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                document.getElementById('modalAuteur').textContent    = btn.dataset.auteur;
                document.getElementById('modalTelephone').textContent = btn.dataset.telephone;
                document.getElementById('modalEmail').textContent     = btn.dataset.email;
                document.getElementById('modalPlaces').textContent    = btn.dataset.places;
            });
        </script>
    <?php endif; ?>
<?php endif; ?>
