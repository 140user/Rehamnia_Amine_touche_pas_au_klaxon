-- Utilisation de la base de données
USE touche_pas_au_klaxon;

-- Création de la table des agences
CREATE TABLE agences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Création de la table des utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('employe', 'admin') DEFAULT 'employe'
) ENGINE=InnoDB;

-- Création de la table des trajets
CREATE TABLE trajets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_heure_depart DATETIME NOT NULL,
    date_heure_arrivee DATETIME NOT NULL,
    nombre_places_total INT NOT NULL,
    nombre_places_disponibles INT NOT NULL,
    id_agence_depart INT NOT NULL,
    id_agence_arrivee INT NOT NULL,
    id_utilisateur INT NOT NULL,
    FOREIGN KEY (id_agence_depart) REFERENCES agences(id) ON DELETE CASCADE,
    FOREIGN KEY (id_agence_arrivee) REFERENCES agences(id) ON DELETE CASCADE,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;