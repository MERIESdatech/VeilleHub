# VeilleHub

Application web de gestion des veilles de classe : apprenants, sujets et présentations, avec un tableau de bord statistique.

## Aperçu de la base de données

![Diagramme ERD de VeilleHub](./database/erd.svg)

## Fonctionnalités

- Gestion des apprenants et des sujets.
- Suivi des présentations et des notes.
- Tableau de bord : indicateurs clés, moyennes, top 3 et éléments en attente.

## Technologies

- PHP — PDO
- MySQL
- HTML / CSS

## Installation

1. Créer la base et les tables en important `database/schema.sql` dans MySQL.
2. Vérifier les paramètres de connexion dans `config/database.php` (hôte, port, nom de base et identifiants).
3. Depuis le dossier du projet, lancer le serveur PHP :

   ```bash
   php -S localhost:8000
   ```

4. Ouvrir `http://localhost:8000` dans le navigateur.

---

*Projet pédagogique — VeilleHub.*
