-- Insertion des agences
INSERT INTO agences (nom) VALUES
('Paris'),
('Lyon'),
('Marseille'),
('Toulouse'),
('Nice'),
('Nantes'),
('Strasbourg'),
('Montpellier'),
('Bordeaux'),
('Lille'),
('Rennes'),
('Reims');

-- Insertion des utilisateurs
-- Le mot de passe par défaut pour ce jeu d'essai est '123456'
-- Alexandre Martin est défini avec le rôle 'admin', les autres sont 'employe'
INSERT INTO utilisateurs (nom, prenom, telephone, email, mot_de_passe, role) VALUES
('Martin', 'Alexandre', '0612345678', 'alexandre.martin@email.fr', '123456', 'admin'),
('Dubois', 'Sophie', '0698765432', 'sophie.dubois@email.fr', '123456', 'employe'),
('Bernard', 'Julien', '0622446688', 'julien.bernard@email.fr', '123456', 'employe'),
('Moreau', 'Camille', '0611223344', 'camille.moreau@email.fr', '123456', 'employe'),
('Lefèvre', 'Lucie', '0777889900', 'lucie.lefevre@email.fr', '123456', 'employe'),
('Leroy', 'Thomas', '0655443322', 'thomas.leroy@email.fr', '123456', 'employe'),
('Roux', 'Chloé', '0633221199', 'chloe.roux@email.fr', '123456', 'employe'),
('Petit', 'Maxime', '0766778899', 'maxime.petit@email.fr', '123456', 'employe'),
('Garnier', 'Laura', '0688776655', 'laura.garnier@email.fr', '123456', 'employe'),
('Dupuis', 'Antoine', '0744556677', 'antoine.dupuis@email.fr', '123456', 'employe'),
('Lefebvre', 'Emma', '0699887766', 'emma.lefebvre@email.fr', '123456', 'employe'),
('Fontaine', 'Louis', '0655667788', 'louis.fontaine@email.fr', '123456', 'employe'),
('Chevalier', 'Clara', '0788990011', 'clara.chevalier@email.fr', '123456', 'employe'),
('Robin', 'Nicolas', '0644332211', 'nicolas.robin@email.fr', '123456', 'employe'),
('Gauthier', 'Marine', '0677889922', 'marine.gauthier@email.fr', '123456', 'employe'),
('Fournier', 'Pierre', '0722334455', 'pierre.fournier@email.fr', '123456', 'employe'),
('Girard', 'Sarah', '0688665544', 'sarah.girard@email.fr', '123456', 'employe'),
('Lambert', 'Hugo', '0611223366', 'hugo.lambert@email.fr', '123456', 'employe'),
('Masson', 'Julie', '0733445566', 'julie.masson@email.fr', '123456', 'employe'),
('Henry', 'Arthur', '0666554433', 'arthur.henry@email.fr', '123456', 'employe');