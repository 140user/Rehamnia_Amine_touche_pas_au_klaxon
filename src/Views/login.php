<div style="max-width: 400px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #333;">Connexion</h2>
    
    <form action="/Rehamnia_Amine_touche_pas_au_klaxon/public/login" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
        <div>
            <label for="email" style="font-weight: bold; color: #555;">Email :</label><br>
            <input type="email" id="email" name="email" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>
        
        <div>
            <label for="password" style="font-weight: bold; color: #555;">Mot de passe :</label><br>
            <input type="password" id="password" name="password" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>
        
        <button type="submit" style="background-color: #2c3e50; color: white; padding: 10px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">Se connecter</button>
    </form>
</div>