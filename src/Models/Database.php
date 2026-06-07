<?php

namespace Models;

use PDO;
use PDOException;

class Database {
    private static $instance = null;
    private $connection;

    // Paramètres de connexion (XAMPP par défaut)
    private $host = 'localhost';
    private $db_name = 'touche_pas_au_klaxon';
    private $username = 'root';
    private $password = ''; // Laisse vide si tu n'as pas mis de mot de passe sur XAMPP

    private function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", 
                $this->username, 
                $this->password
            );
            // On configure PDO pour qu'il génère des exceptions en cas d'erreur SQL
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // On s'assure de récupérer les résultats sous forme de tableau associatif par défaut
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            echo "Erreur de connexion : " . $exception->getMessage();
        }
    }

    // Méthode pour récupérer l'instance unique de la connexion
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance->connection;
    }
}