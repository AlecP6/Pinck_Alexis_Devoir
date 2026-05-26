<?php

namespace App\Controllers;

use App\Models\TrajetModel;
use App\Models\AgenceModel;

/**
 * Contrôleur des trajets.
 *
 * Gère la création, la modification et la suppression des trajets.
 * La création et la modification sont réservées aux utilisateurs connectés.
 * La suppression d'un trajet par un utilisateur est limitée à ses propres trajets ;
 * l'administrateur peut supprimer tous les trajets.
 */
class TrajetController extends Controller
{
    /** @var TrajetModel Modèle des trajets */
    private TrajetModel $trajetModel;

    /** @var AgenceModel Modèle des agences */
    private AgenceModel $agenceModel;

    /**
     * Initialise le contrôleur avec les modèles nécessaires.
     */
    public function __construct()
    {
        $this->trajetModel = new TrajetModel();
        $this->agenceModel = new AgenceModel();
    }

    /**
     * Affiche le formulaire de création d'un trajet.
     *
     * @return void
     */
    public function showCreate(): void
    {
        $this->requireLogin();

        $this->render('trajet/create', [
            'agences'    => $this->agenceModel->findAll(),
            'user'       => $_SESSION['user'],
            'isLoggedIn' => true,
            'isAdmin'    => $this->isAdmin(),
        ]);
    }

    /**
     * Traite la soumission du formulaire de création d'un trajet.
     *
     * Effectue les contrôles de cohérence avant d'enregistrer :
     * - agences de départ et d'arrivée différentes,
     * - date d'arrivée postérieure à la date de départ,
     * - date de départ dans le futur,
     * - nombre de places positif.
     *
     * @return void
     */
    public function create(): void
    {
        $this->requireLogin();

        $errors = $this->validateTrajetData($_POST);

        if (!empty($errors)) {
            foreach ($errors as $error) {
                $this->setFlash($error, 'danger');
            }
            $this->redirect('/trajet/create');
        }

        $data = [
            'agence_depart_id'  => (int) $_POST['agence_depart_id'],
            'agence_arrivee_id' => (int) $_POST['agence_arrivee_id'],
            'gdh_depart'        => $_POST['gdh_depart'],
            'gdh_arrivee'       => $_POST['gdh_arrivee'],
            'places_totales'    => (int) $_POST['places_totales'],
            'utilisateur_id'    => (int) $_SESSION['user']['id'],
        ];

        if ($this->trajetModel->create($data)) {
            $this->setFlash('Le trajet a été créé avec succès.', 'success');
        } else {
            $this->setFlash('Une erreur est survenue lors de la création du trajet.', 'danger');
        }

        $this->redirect('/');
    }

    /**
     * Affiche le formulaire de modification d'un trajet.
     *
     * @param  int $id Identifiant du trajet à modifier.
     * @return void
     */
    public function showEdit(int $id): void
    {
        $this->requireLogin();

        $trajet = $this->trajetModel->find($id);

        if ($trajet === false) {
            $this->setFlash('Trajet introuvable.', 'danger');
            $this->redirect('/');
        }

        if (!$this->isAdmin() && (int) $trajet['utilisateur_id'] !== (int) $_SESSION['user']['id']) {
            $this->setFlash('Vous n\'êtes pas autorisé à modifier ce trajet.', 'danger');
            $this->redirect('/');
        }

        $this->render('trajet/edit', [
            'trajet'     => $trajet,
            'agences'    => $this->agenceModel->findAll(),
            'user'       => $_SESSION['user'],
            'isLoggedIn' => true,
            'isAdmin'    => $this->isAdmin(),
        ]);
    }

    /**
     * Traite la soumission du formulaire de modification d'un trajet.
     *
     * @param  int $id Identifiant du trajet à modifier.
     * @return void
     */
    public function update(int $id): void
    {
        $this->requireLogin();

        $trajet = $this->trajetModel->find($id);

        if ($trajet === false) {
            $this->setFlash('Trajet introuvable.', 'danger');
            $this->redirect('/');
        }

        if (!$this->isAdmin() && (int) $trajet['utilisateur_id'] !== (int) $_SESSION['user']['id']) {
            $this->setFlash('Vous n\'êtes pas autorisé à modifier ce trajet.', 'danger');
            $this->redirect('/');
        }

        $errors = $this->validateTrajetData($_POST);

        if (!empty($errors)) {
            foreach ($errors as $error) {
                $this->setFlash($error, 'danger');
            }
            $this->redirect('/trajet/' . $id . '/edit');
        }

        $placesDispo = (int) $_POST['places_disponibles'];
        $placesTotales = (int) $_POST['places_totales'];

        if ($placesDispo > $placesTotales) {
            $placesDispo = $placesTotales;
        }

        $data = [
            'agence_depart_id'   => (int) $_POST['agence_depart_id'],
            'agence_arrivee_id'  => (int) $_POST['agence_arrivee_id'],
            'gdh_depart'         => $_POST['gdh_depart'],
            'gdh_arrivee'        => $_POST['gdh_arrivee'],
            'places_totales'     => $placesTotales,
            'places_disponibles' => $placesDispo,
        ];

        if ($this->trajetModel->update($id, $data)) {
            $this->setFlash('Le trajet a été modifié.', 'success');
        } else {
            $this->setFlash('Une erreur est survenue lors de la modification.', 'danger');
        }

        $this->redirect('/');
    }

    /**
     * Supprime un trajet.
     *
     * Un utilisateur ne peut supprimer que ses propres trajets.
     * L'administrateur peut supprimer tous les trajets.
     *
     * @param  int $id Identifiant du trajet à supprimer.
     * @return void
     */
    public function delete(int $id): void
    {
        $this->requireLogin();

        $trajet = $this->trajetModel->find($id);

        if ($trajet === false) {
            $this->setFlash('Trajet introuvable.', 'danger');
            $this->redirect('/');
        }

        if (!$this->isAdmin() && (int) $trajet['utilisateur_id'] !== (int) $_SESSION['user']['id']) {
            $this->setFlash('Vous n\'êtes pas autorisé à supprimer ce trajet.', 'danger');
            $this->redirect('/');
        }

        if ($this->trajetModel->delete($id)) {
            $this->setFlash('Le trajet a été supprimé.', 'success');
        } else {
            $this->setFlash('Une erreur est survenue lors de la suppression.', 'danger');
        }

        if ($this->isAdmin()) {
            $this->redirect('/admin/trajets');
        } else {
            $this->redirect('/');
        }
    }

    /**
     * Valide les données d'un formulaire de trajet.
     *
     * @param  array<string,mixed> $data Données POST.
     * @return string[]                  Tableau des messages d'erreur (vide si valide).
     */
    private function validateTrajetData(array $data): array
    {
        $errors = [];

        $departId  = (int) ($data['agence_depart_id'] ?? 0);
        $arriveeId = (int) ($data['agence_arrivee_id'] ?? 0);

        if ($departId === 0 || $arriveeId === 0) {
            $errors[] = 'Veuillez sélectionner les agences de départ et d\'arrivée.';
        }

        if ($departId !== 0 && $departId === $arriveeId) {
            $errors[] = 'L\'agence de départ et l\'agence d\'arrivée doivent être différentes.';
        }

        $gdhDepart  = $data['gdh_depart'] ?? '';
        $gdhArrivee = $data['gdh_arrivee'] ?? '';

        if (empty($gdhDepart) || empty($gdhArrivee)) {
            $errors[] = 'Veuillez renseigner les dates et heures de départ et d\'arrivée.';
        } else {
            $tsDepart  = strtotime($gdhDepart);
            $tsArrivee = strtotime($gdhArrivee);

            if ($tsDepart === false || $tsArrivee === false) {
                $errors[] = 'Les dates renseignées sont invalides.';
            } else {
                if ($tsDepart <= time()) {
                    $errors[] = 'La date de départ doit être dans le futur.';
                }

                if ($tsArrivee <= $tsDepart) {
                    $errors[] = 'La date d\'arrivée doit être postérieure à la date de départ.';
                }
            }
        }

        $places = (int) ($data['places_totales'] ?? 0);
        if ($places < 1) {
            $errors[] = 'Le nombre de places doit être supérieur à 0.';
        }

        return $errors;
    }
}
