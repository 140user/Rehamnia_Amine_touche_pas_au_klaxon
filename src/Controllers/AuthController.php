<?php
namespace Controllers;
use Models\Utilisateur;

class AuthController {
    
    // Affiche le formulaire HTML
    public function loginForm() {
        ob_start();
        require_once __DIR__ . '/../Views/login.php';
        $content = ob_get_clean();
        require_once __DIR__ . '/../Views/layout.php';
    }

    // Traite les données envoyées par le formulaire
    public function login() {
        if (isset($_POST['email']) && isset($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new Utilisateur();
            $user = $userModel->getByEmail($email);

            // On vérifie si l'utilisateur existe et si le mot de passe correspond
            // (Assure-toi que la colonne s'appelle bien 'mot_de_passe' dans ta base)
            if ($user && $user['mot_de_passe'] === $password) {
                // Succès : on enregistre son ID en session et on le renvoie à l'accueil
                $_SESSION['user_id'] = $user['id'];
                header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/');
                exit;
            } else {
                // Échec : on affiche une erreur
                echo "<h3 style='color:red; text-align:center;'>Email ou mot de passe incorrect.</h3>";
                $this->loginForm(); // On réaffiche le formulaire
            }
        }
    }
    // Déconnecte l'utilisateur
    public function logout() {
        session_destroy(); // On détruit la session
        header('Location: /Rehamnia_Amine_touche_pas_au_klaxon/public/'); // Retour à l'accueil
        exit;
    }
}