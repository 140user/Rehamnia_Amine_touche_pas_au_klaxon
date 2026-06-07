<div style="max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #00497c;">Proposer un trajet</h2>
    
    <form action="/Rehamnia_Amine_touche_pas_au_klaxon/public/trajet/create" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
        
        <div>
            <label style="font-weight: bold; color: #384050;">ID Agence de Départ :</label><br>
            <input type="number" name="id_agence_depart" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div>
            <label style="font-weight: bold; color: #384050;">ID Agence d'Arrivée :</label><br>
            <input type="number" name="id_agence_arrivee" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div>
            <label style="font-weight: bold; color: #384050;">Date et Heure de Départ :</label><br>
            <input type="datetime-local" name="date_heure_depart" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div>
            <label style="font-weight: bold; color: #384050;">Date et Heure d'Arrivée :</label><br>
            <input type="datetime-local" name="date_heure_arrivee" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div>
            <label style="font-weight: bold; color: #384050;">Nombre de places total :</label><br>
            <input type="number" name="nombre_places_total" min="1" max="8" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        
        <button type="submit" style="background-color: #82b864; color: white; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 16px;">Créer le trajet</button>
    </form>
</div>