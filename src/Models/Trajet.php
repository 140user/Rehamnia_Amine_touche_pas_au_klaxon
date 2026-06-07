<?php

namespace Models;

use PDO;

class Trajet {
    private $db;

    public function __construct() {
        
        $this->db = Database::getInstance();
    }

 // Récupère les trajets avec les infos des agences ET de l'auteur
    public function getTrajetsDisponibles() {
        // La requête SQL avec les JOIN corrigés (utilisation de .id)
        $sql = "SELECT 
                    t.id AS id_trajet, 
                    t.date_heure_depart, 
                    t.nombre_places_total, 
                    t.nombre_places_disponibles, 
                    t.id_utilisateur,
                    ad.nom AS ville_depart, 
                    aa.nom AS ville_arrivee,
                    u.nom, 
                    u.prenom, 
                    u.telephone, 
                    u.email
                FROM trajets t
                INNER JOIN agences ad ON t.id_agence_depart = ad.id
                INNER JOIN agences aa ON t.id_agence_arrivee = aa.id
                INNER JOIN utilisateurs u ON t.id_utilisateur = u.id
                WHERE t.nombre_places_disponibles > 0 
                  AND t.date_heure_depart > NOW()
                ORDER BY t.date_heure_depart ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    // Fonction pour insérer un nouveau trajet dans la base de données
    public function createTrajet($id_agence_depart, $id_agence_arrivee, $date_heure_depart, $date_heure_arrivee, $nombre_places, $id_utilisateur) {
        $sql = "INSERT INTO trajets (id_agence_depart, id_agence_arrivee, date_heure_depart, date_heure_arrivee, nombre_places_total, nombre_places_disponibles, id_utilisateur) 
                VALUES (:depart, :arrivee, :date_depart, :date_arrivee, :places, :places_dispo, :user_id)";
        
        $stmt = $this->db->prepare($sql);
        
        // On exécute la requête en liant les données du formulaire
        return $stmt->execute([
            'depart' => $id_agence_depart,
            'arrivee' => $id_agence_arrivee,
            'date_depart' => $date_heure_depart,
            'date_arrivee' => $date_heure_arrivee,
            'places' => $nombre_places,
            'places_dispo' => $nombre_places, // Au moment de la création, toutes les places sont disponibles
            'user_id' => $id_utilisateur
        ]);
    }
  
    public function getTrajetById($id) {
        $sql = "SELECT * FROM trajets WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
    // Fonction pour mettre à jour un trajet existant dans la base de données
    public function updateTrajet($id_trajet, $id_agence_depart, $id_agence_arrivee, $date_heure_depart, $date_heure_arrivee, $nombre_places, $id_utilisateur) {
        $sql = "UPDATE trajets 
                SET id_agence_depart = :depart, 
                    id_agence_arrivee = :arrivee, 
                    date_heure_depart = :date_depart, 
                    date_heure_arrivee = :date_arrivee, 
                    nombre_places_total = :places 
                WHERE id = :id AND id_utilisateur = :user_id";
        
        $stmt = $this->db->prepare($sql);
        
        // On exécute la requête avec les nouvelles données
        return $stmt->execute([
            'depart' => $id_agence_depart,
            'arrivee' => $id_agence_arrivee,
            'date_depart' => $date_heure_depart,
            'date_arrivee' => $date_heure_arrivee,
            'places' => $nombre_places,
            'id' => $id_trajet,
            'user_id' => $id_utilisateur // Sécurité supplémentaire : on s'assure que c'est bien son créateur
        ]);
    }
}