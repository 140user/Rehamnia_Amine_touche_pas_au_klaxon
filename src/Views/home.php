<h1>🚀 Trajets disponibles</h1>

    <div class="trajets-container">
        <?php if (!empty($trajets)): ?>
            <?php foreach ($trajets as $trajet): ?>
                <div class="trajet-card" style="position: relative; padding-bottom: 20px;">
                    <div class="trajet-villes">
                        <strong><?= htmlspecialchars($trajet['ville_depart']) ?></strong> ➔ <strong><?= htmlspecialchars($trajet['ville_arrivee']) ?></strong>
                    </div>
                    <div class="trajet-details">
                        <p>📅 Départ le : <?= date('d/m/Y à H:i', strtotime($trajet['date_heure_depart'])) ?></p>
                        <p>💺 Places restantes : <span class="badge"><?= htmlspecialchars($trajet['nombre_places_disponibles']) ?> / <?= htmlspecialchars($trajet['nombre_places_total']) ?></span></p>
                    </div>

                    <!-- NOUVELLE ZONE D'ACTIONS (Visible uniquement si connecté) -->
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="trajet-actions" style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 15px;">
                            
                            <!-- Bouton Détails : Visible par tous les connectés -->
                            <button type="button" style="background-color: #0074c7; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold;" data-bs-toggle="modal" data-bs-target="#modalTrajet<?= htmlspecialchars($trajet['id_trajet'] ?? '') ?>">
                                Détails
                            </button>

                            <!-- Boutons Auteur : Visibles UNIQUEMENT si connecté = créateur du trajet -->
                            <?php if (isset($trajet['id_utilisateur']) && $_SESSION['user_id'] == $trajet['id_utilisateur']): ?>
                                <a href="/Rehamnia_Amine_touche_pas_au_klaxon/public/trajet/edit?id=<?= htmlspecialchars($trajet['id_trajet'] ?? '') ?>" style="background-color: #384050; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; margin-left: 10px; font-weight: bold; font-size: 14px;">Modifier</a>
                                <a href="/Rehamnia_Amine_touche_pas_au_klaxon/public/trajet/delete?id=<?= htmlspecialchars($trajet['id_trajet'] ?? '') ?>" onclick="return confirm('Confirmer la suppression définitive de ce trajet ?');" style="background-color: #cd2c2e; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; margin-left: 10px; font-weight: bold; font-size: 14px;">Supprimer</a>
                            <?php endif; ?>

                        </div>

                        <!-- Fenêtre Modale pour les détails -->
                        <div class="modal fade" id="modalTrajet<?= htmlspecialchars($trajet['id_trajet'] ?? '') ?>" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header" style="background-color: #00497c; color: white;">
                                <h5 class="modal-title">Détails du créateur</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                              </div>
                              <div class="modal-body">
                                <!-- Ces informations de l'employé doivent provenir de la base de données -->
                                <p><strong>👤 Identité :</strong> <?= htmlspecialchars($trajet['prenom'] ?? 'N/A') ?> <?= htmlspecialchars($trajet['nom'] ?? 'N/A') ?></p>
                                <p><strong>📞 Téléphone :</strong> <?= htmlspecialchars($trajet['telephone'] ?? 'N/A') ?></p>
                                <p><strong>✉️ Email :</strong> <?= htmlspecialchars($trajet['email'] ?? 'N/A') ?></p>
                                <p><strong>💺 Nombre total de places :</strong> <?= htmlspecialchars($trajet['nombre_places_total']) ?></p>
                              </div>
                            </div>
                          </div>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center;">Aucun trajet disponible pour le moment.</p>
        <?php endif; ?>
    </div>