<?php
/**
 * Vue : liste des agences avec actions CRUD (admin).
 *
 * Variables attendues : $agences (array)
 */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Agences</h1>
    <a href="/admin/agences/create" class="btn btn-dark btn-sm">Ajouter une agence</a>
</div>

<?php if (empty($agences)): ?>
    <p class="text-muted">Aucune agence enregistrée.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($agences as $agence): ?>
                    <tr>
                        <td><?= (int) $agence['id'] ?></td>
                        <td><?= htmlspecialchars($agence['nom']) ?></td>
                        <td class="text-nowrap text-end">
                            <a href="/admin/agences/<?= (int) $agence['id'] ?>/edit"
                               class="btn btn-sm btn-outline-secondary" title="Modifier">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form method="POST"
                                  action="/admin/agences/<?= (int) $agence['id'] ?>/delete"
                                  class="d-inline"
                                  onsubmit="return confirm('Supprimer l\'agence <?= htmlspecialchars(addslashes($agence['nom'])) ?> ?')">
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
