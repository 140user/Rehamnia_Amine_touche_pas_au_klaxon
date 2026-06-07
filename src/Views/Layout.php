<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Touche Pas Au Klaxon</title>
    
    <!-- 1. Le CSS de Bootstrap pour cacher la modale et styliser les boutons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- 2. Le style CSS pour redonner l'aspect "carte" blanche à tes trajets -->
    <style>
        body { background-color: #f1f8fc; font-family: sans-serif; margin: 0; }
        .trajets-container { display: flex; flex-direction: column; gap: 20px; max-width: 800px; margin: 0 auto; }
        .trajet-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .trajet-villes { font-size: 1.2em; color: #00497c; margin-bottom: 15px; }
        .trajet-details p { margin: 5px 0; color: #555; }
        .badge { background-color: #82b864; color: white; padding: 4px 8px; border-radius: 12px; font-size: 0.9em; }
    </style>
</head>
<body>

    <!-- Notre barre de navigation -->
    <header style="background-color: #384050; padding: 15px; text-align: center; margin-bottom: 20px;">
        <nav>
            <a href="/Rehamnia_Amine_touche_pas_au_klaxon/public/" style="color: white; text-decoration: none; margin: 0 15px; font-weight: bold;">Accueil</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="/Rehamnia_Amine_touche_pas_au_klaxon/public/trajet/create" style="color: #82b864; text-decoration: none; margin: 0 15px; font-weight: bold;">Créer un trajet</a>
                <a href="/Rehamnia_Amine_touche_pas_au_klaxon/public/logout" style="color: #cd2c2e; text-decoration: none; margin: 0 15px; font-weight: bold;">Déconnexion</a>
            <?php else: ?>
                <a href="/Rehamnia_Amine_touche_pas_au_klaxon/public/login" style="color: white; text-decoration: none; margin: 0 15px; font-weight: bold;">Connexion</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Affichage des messages Flash -->
    <?php if (isset($_SESSION['flash_success'])): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; text-align: center; font-weight: bold; max-width: 800px; margin: 10px auto; border-radius: 5px;">
            <?= $_SESSION['flash_success'] ?>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; text-align: center; font-weight: bold; max-width: 800px; margin: 10px auto; border-radius: 5px;">
            <?= $_SESSION['flash_error'] ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Le contenu de tes pages (comme l'accueil) s'affiche ici -->
    <main style="padding: 20px;">
        <?= $content ?>
    </main>

    <!-- 3. Le JavaScript de Bootstrap indispensable pour que le bouton ouvre la fenêtre -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>