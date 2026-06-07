<?php
namespace Controllers;

use Models\Trajet;

class TrajetController {
    
    // Affiche le formulaire de création
    public function create() {
        // Sécurité : On vérifie que l'utilisateur est bien connecté
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/login');
            exit;
        }

        // On prépare l'affichage
        ob_start();
        require_once __DIR__ . '/../Views/trajet_create.php';
        $content = ob_get_clean();
        
        require_once __DIR__ . '/../Views/layout.php';
    }

    // Reçoit les données du formulaire et les vérifie avant de sauvegarder
    public function store() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_agence_depart = $_POST['id_agence_depart'];
            $id_agence_arrivee = $_POST['id_agence_arrivee'];
            $date_heure_depart = $_POST['date_heure_depart'];
            $date_heure_arrivee = $_POST['date_heure_arrivee'];
            $nombre_places = $_POST['nombre_places_total'];
            $id_utilisateur = $_SESSION['user_id'];

            // 1er Contrôle du brief : L'agence de départ et d'arrivée doivent être différentes
            if ($id_agence_depart == $id_agence_arrivee) {
                $_SESSION['flash_error'] = "L'agence de départ et d'arrivée doivent être différentes.";
                header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/trajet/create');
                exit;
            }

            // 2ème Contrôle du brief : On ne peut pas arriver avant d'être parti
            if (strtotime($date_heure_arrivee) <= strtotime($date_heure_depart)) {
                $_SESSION['flash_error'] = "La date d'arrivée ne peut pas être antérieure ou égale à la date de départ.";
                header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/trajet/create');
                exit;
            }

            // Si tout est bon, on appelle notre Modèle pour enregistrer dans la base
            $trajetModel = new Trajet();
            $trajetModel->createTrajet($id_agence_depart, $id_agence_arrivee, $date_heure_depart, $date_heure_arrivee, $nombre_places, $id_utilisateur);

            // Message Flash de réussite exigé par les consignes
            $_SESSION['flash_success'] = "Votre trajet a été créé avec succès !";

            // Redirection vers la liste des trajets (Accueil)
            header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/');
            exit;
        }
    }

    // Affiche le formulaire de modification avec les données actuelles
    public function edit() {
        // Sécurité : l'utilisateur doit être connecté
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/login');
            exit;
        }

        // Sécurité : on vérifie qu'un ID de trajet a bien été envoyé dans l'URL
        if (!isset($_GET['id'])) {
            header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/');
            exit;
        }

        $trajetModel = new Trajet();
        $trajet = $trajetModel->getTrajetById($_GET['id']);

        // Sécurité absolue : on vérifie que le trajet existe ET que l'utilisateur connecté est bien le créateur
        if (!$trajet || $trajet['id_utilisateur'] != $_SESSION['user_id']) {
            $_SESSION['flash_error'] = "Vous n'avez pas l'autorisation de modifier ce trajet.";
            header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/');
            exit;
        }

        // Si tout est bon, on affiche la vue avec le formulaire pré-rempli
        ob_start();
        require_once __DIR__ . '/../Views/trajet_edit.php';
        $content = ob_get_clean();
        require_once __DIR__ . '/../Views/layout.php';
    }

    // Reçoit les données du formulaire de modification et met à jour le trajet
    public function update() {
        // Sécurité : l'utilisateur doit être connecté
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/login');
            exit;
        }

        // On vérifie que le formulaire a bien été envoyé en POST et qu'on a un ID
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
            $id_trajet = $_GET['id'];
            $id_agence_depart = $_POST['id_agence_depart'];
            $id_agence_arrivee = $_POST['id_agence_arrivee'];
            $date_heure_depart = $_POST['date_heure_depart'];
            $date_heure_arrivee = $_POST['date_heure_arrivee'];
            $nombre_places = $_POST['nombre_places_total'];
            $id_utilisateur = $_SESSION['user_id'];

            // Contrôle du brief : L'agence de départ et d'arrivée doivent être différentes
            if ($id_agence_depart == $id_agence_arrivee) {
                $_SESSION['flash_error'] = "L'agence de départ et d'arrivée doivent être différentes.";
                header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/trajet/edit?id=' . $id_trajet);
                exit;
            }

            // Contrôle du brief : On ne peut pas arriver avant d'être parti
            if (strtotime($date_heure_arrivee) <= strtotime($date_heure_depart)) {
                $_SESSION['flash_error'] = "La date d'arrivée ne peut pas être antérieure ou égale à la date de départ.";
                header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/trajet/edit?id=' . $id_trajet);
                exit;
            }

            $trajetModel = new Trajet();
            
            // Double sécurité : on vérifie que le trajet appartient bien à cet utilisateur avant de modifier
            $trajetActuel = $trajetModel->getTrajetById($id_trajet);
            if (!$trajetActuel || $trajetActuel['id_utilisateur'] != $id_utilisateur) {
                $_SESSION['flash_error'] = "Action non autorisée.";
                header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/');
                exit;
            }

            // Si tout est bon, on met à jour !
            $trajetModel->updateTrajet($id_trajet, $id_agence_depart, $id_agence_arrivee, $date_heure_depart, $date_heure_arrivee, $nombre_places, $id_utilisateur);

            // Message Flash de réussite et redirection vers l'accueil
            $_SESSION['flash_success'] = "Votre trajet a été mis à jour avec succès !";
            header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/');
            exit;
        }
    }

    // Fonction de test pour le bouton Supprimer
    public function delete() {
        echo "<h2 style='color: #cd2c2e; text-align: center; margin-top: 50px; font-family: sans-serif;'>🗑️ Parfait ! Le bouton Supprimer arrive bien jusqu'ici.</h2>";
    }  
}