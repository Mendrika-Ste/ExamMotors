# Coopérative de livraison à moto — Antananarivo

Application de gestion réalisée avec **PHP Flight MVC** et **MySQL**.

## Contenu du dépôt

- `app/` : contrôleurs, modèles, vues, configuration et middleware.
- `public/` : point d’entrée web (`index.php`).
- `database/create_tables.sql` : création des tables, contraintes, vues et trigger.
- `database/insert_data.sql` : jeu de données fictives de test (octobre et novembre 2026).
- `database/requetes.sql` et `database/vues.sql` : requêtes et vues SQL.
- `database/init.php` : initialisation de la base.
- `database/verifier.php` : vérification de la structure de la base.
- `docs/mcd.pdf` : modèle conceptuel.
- `docs/schema_tables.pdf` : schéma relationnel / tables.
- `docs/regles_gestion.pdf` : règles de gestion.

## Prérequis

- PHP avec les extensions `pdo` et `pdo_mysql`.
- MySQL ou MariaDB.
- Composer.

## Installation

1. Cloner le dépôt puis entrer dans le dossier :

   ```bash
   git clone https://github.com/Mendrika-Ste/ExamMotors.git
   cd ExamMotors/livraison-mysql
   ```

   Adapter le chemin si le contenu du dossier `livraison-mysql` est directement à la racine du dépôt.

2. Installer les dépendances :

   ```bash
   composer install
   ```

3. Configurer la connexion MySQL. Par défaut, l’application utilise :
   - hôte : `127.0.0.1`
   - port : `3306`
   - base : `livraison_moto`
   - utilisateur : `root`
   - mot de passe : vide

   Ces valeurs peuvent être remplacées par les variables d’environnement `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` et `DB_PASS`.

4. Créer les tables et charger les données de test :

   ```bash
   php database/init.php
   ```

   **Attention :** cette commande recrée les tables et efface les données déjà présentes dans ces tables.

   Pour créer uniquement la structure sans données :

   ```bash
   php database/init.php --vide
   ```

   Pour recréer uniquement les vues :

   ```bash
   php database/init.php --vues
   ```

5. Vérifier la base :

   ```bash
   php database/verifier.php
   ```

## Lancement

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Puis ouvrir `http://localhost:8000` dans le navigateur.

## Données de test

Le script insère plusieurs motos, livreurs, dépôts et zones, des distances, des paramètres de salaire, des pannes et des tournées en **octobre et novembre 2026**. Les données sont fictives.

## Identifiants de test

Le dépôt ne définit pas ici de mot de passe universel garanti. Consulter le mécanisme d’authentification dans `app/Models/UserModel.php` et `app/Controllers/AuthController.php` et créer/configurer le compte selon le code du projet.

## Vérifications

La syntaxe PHP des fichiers de l’application a été contrôlée avec `php -l`. La connexion et l’exécution SQL doivent être vérifiées sur une installation MySQL locale, car elles dépendent de la configuration de la machine.

## Binôme

- RANDRIANIAINA Harena Sarobidy — ETU004699
- ANDRIALALAINA Mendrika Stephanie — ETU004731
