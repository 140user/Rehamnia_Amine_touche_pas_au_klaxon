<?php

namespace Models;

use PDO;

class Utilisateur {
    private $db;

    public function __construct() {
        // On fait exactement comme dans Trajet.php
        $this->db = Database::getInstance();
    }

    public function getByEmail($email) {
        // On utilise $this->db comme dans Trajet
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}