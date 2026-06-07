# 🚗 Touche Pas Au Klaxon - Covoiturage d'Entreprise


## 📝 Présentation du projet

**Touche Pas Au Klaxon** est une application web intranet dédiée au covoiturage entre les différentes agences d'une entreprise. Ce projet a été intégralement développé en respectant scrupuleusement l'architecture logicielle **MVC (Modèle-Vue-Contrôleur)**.

L'objectif principal est de faciliter la mobilité des collaborateurs tout en réduisant l'empreinte carbone de l'entreprise. L'application se connecte directement aux données fournies par les Ressources Humaines (RH), ce qui signifie qu'il n'y a **aucun système d'inscription** : les comptes employés sont pré-existants et gérés en interne.

## ✨ Fonctionnalités clés
- **Architecture MVC** personnalisée assurant une séparation stricte des responsabilités.
- **Système de routage** dynamique (via *Buki Router*).
- **CRUD complet** (Création, Lecture, Modification, Suppression) pour la gestion des trajets.
- **Sécurisation des accès et des actions** : 
  - Affichage conditionnel des boutons d'action.
  - Un utilisateur ne peut modifier ou supprimer que ses propres trajets.
  - Contrôles de cohérence métiers (dates logiques, agences de départ/arrivée distinctes).
- **Interface responsive** et moderne basée sur Bootstrap 5.

## 📁 Structure du code (MVC)
- `/public/` : Point d'entrée de l'application (`index.php`) et initialisation du routeur.
- `/src/Controllers/` : Contient la logique applicative et les contrôles de sécurité (ex: `TrajetController.php`).
- `/src/Models/` : Contient les requêtes SQL préparées (PDO) pour interagir avec la base de données.
- `/src/Views/` : Contient l'interface utilisateur (fichiers HTML/PHP) et le layout principal.
- `/vendor/` : Dépendances gérées par Composer.

## ⚙️ Prérequis techniques
Pour faire tourner ce projet en local, la configuration suivante est requise :
- Serveur web local (XAMPP, WAMP, ou Laragon).
- **PHP 8.0** ou une version supérieure.
- Gestionnaire de paquets **Composer**.
- Serveur de base de données MySQL ou MariaDB.

## 🚀 Guide d'installation pas-à-pas

1. **Cloner ou placer le projet**
   Placez le dossier du projet dans le répertoire public de votre serveur local (ex: `C:\xampp\htdocs\`). 
   ⚠️ *Le dossier racine doit obligatoirement se nommer `Rehamnia_Amine_touche_pas_au_klaxon` pour que les chemins absolus fonctionnent.*

2. **Installer les dépendances PHP**
   Ouvrez un terminal à la racine du projet et générez l'autoloader avec la commande suivante :
   `composer install`

3. **Configurer la Base de Données**
   - Ouvrez votre gestionnaire de base de données (ex: phpMyAdmin).
   - Créez une nouvelle base de données nommée `touche_pas_au_klaxon`.
   - Importez le fichier `database.sql` (fourni à la racine) pour créer la structure des tables.
   - Importez ensuite le fichier `fixtures.sql` pour peupler la base avec le jeu d'essais RH (Agences, Employés et Trajets de démonstration).

4. **Démarrer l'application**
   Ouvrez votre navigateur web et accédez à l'URL suivante :
   `http://localhost/Rehamnia_Amine_touche_pas_au_klaxon/public/`

## 👤 Comptes de test (Jeu d'essais RH)
Pour évaluer les différentes restrictions de l'application (notamment les droits de modification sur les trajets), voici les profils de test :

| Profil | Identifiant (Email) | Mot de passe |
| :--- | :--- | :--- |
| 🔴 **Administrateur** | `alexandre.martin@email.fr` | `123456` |
| 🟢 **Employé (Auteur)** | `sophie.dubois@email.fr` | `123456` |
| 🟢 **Employé (Standard)**| `julien.bernard@email.fr` | `123456` |

---
