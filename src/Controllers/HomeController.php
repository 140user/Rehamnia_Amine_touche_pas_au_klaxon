<?php

namespace Controllers;

use Models\Trajet;

class HomeController {
    public function index() {
        // 1. On va chercher les données dans le Modèle
        $trajetModel = new Trajet();
        $trajets = $trajetModel->getTrajetsDisponibles();
        
        // 2. On allume la "caméra" (mémoire tampon)
        ob_start();
        
        // 3. On charge la vue spécifique (le "steak")
        require_once __DIR__ . '/../Views/home.php';
        
        // 4. On coupe la caméra et on stocke tout l'enregistrement HTML dans notre variable $content
        $content = ob_get_clean();
        
        // 5. On charge le gabarit global (le "pain") qui va utiliser ce $content
        require_once __DIR__ . '/../Views/layout.php';
    }
}