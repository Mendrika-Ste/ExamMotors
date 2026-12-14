# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 | RANDRIANIAINA Harena Sarobidy |
| Matricule étudiant 1 | ETU004699 |
| Identifiant Git étudiant 1 | Mosa-Be |
| Étudiant 2 | ANDRIALALAINA Mendrika Stephanie |
| Matricule étudiant 2 | ETU004731 |
| Identifiant Git étudiant 2 | Mendrika-Ste |
| SGBD choisi | MySQL |
| Lien du dépôt Git | https://github.com/Mendrika-Ste/ExamMotors |
| Date de dernière mise à jour | 14 decembre 2026 |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---:|
| 0. Préparation | 5 / 6 |
| 1. Conception de la base | 8 / 8 |
| 2. Jeu de données de test | 6 / 6 |
| 3. Saisie des tournées | 5 / 5 |
| 4. Requêtes : bénéfices et rentabilité | 7 / 7 |
| 5. Pannes et disponibilité | 3 / 5 |
| 6. Salaire des livreurs | 6 / 7 |
| 7. Application web (Flight MVC) | 7 / 7 |
| 8. Finalisation | 1 / 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Dépôt Git créé et partagé avec l'enseignant |Mendrika| Fait | Lien du dépôt renseigné ci-dessus. |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée |Mendrika| Fait | Dépendances Composer présentes ; page d'accueil dans `public/index.php`. |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) |Mendrika| Fait | Dossiers présents sous `app/` : `Controllers`, `Models`, `views`, `config`. |
| [ ] | Connexion à la base configurée et testée | | En cours | Configuration PDO présente dans `app/config/config.php` ; effectuer le test sur une instance MySQL avec `php database/verifier.php`. |
| [x] | Répartition des tâches entre les deux membres du binôme |Harena| Fait | Les deux membres sont identifiés dans le README ; préciser la répartition détaillée si elle est demandée. |
| [x] | Lecture complète du sujet et liste des questions au besoin |Harena| Fait | À confirmer par le binôme. |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) |Mendrika| Fait | `docs/regles_gestion.md` et `docs/regles_gestion.pdf`. |
| [x] | Modèle conceptuel de données (MCD) dessiné |Mendrika| Fait | `docs/mcd.pdf` et `docs/mcd.png`. |
| [x] | Modèle logique de données (MLD) rédigé |Mendrika| Fait | Schéma relationnel des tables dans `docs/schema_tables.pdf` et `docs/schema_tables.png`. |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison |Mendrika| Fait | Tables `moto`, `livreur`, `depot` et `zone` dans `database/create_tables.sql`. |
| [x] | Distance en km définie par couple (dépôt de départ, zone de livraison) |Harena| Fait | Table `distance`, contrainte d'unicité du couple dépôt/zone. |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone |Mendrika| Fait | Table `tournee` dans `database/create_tables.sql`. |
| [x] | Table des pannes de moto (date de début, date de fin) |Harena| Fait | Table `panne` ; `date_fin` peut être NULL pour une panne en cours. |
| [x] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) |Harena| Fait | Tables `versement_minimum` et `taux_salaire`, avec `date_effet`. |

Livrables présents : `docs/mcd.pdf`, `docs/schema_tables.pdf`, `docs/regles_gestion.pdf` et `database/create_tables.sql`.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé |Harena| Fait | Présent dans `database/insert_data.sql` ; `database/init.php` appelle bien ce fichier. |
| [x] | Au moins 4 motos et 4 livreurs |Harena| Fait | Le script contient 5 motos et 6 livreurs. |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances |Harena| Fait | 2 dépôts, 6 zones et les distances associées. |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour |Harena| Fait | 97 tournées datées d'octobre et novembre 2026 ; plusieurs tournées sur plusieurs journées. |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents |Harena| Fait | Affectations sur des motos différentes selon les jours dans le jeu de données. |
| [x] | Pannes insérées, dont une qui chevauche deux mois |Harena| Fait | Exemple : moto 2 en panne du 30/10/2026 au 03/11/2026. |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début |Mendrika| Fait | Champ `datetime-local` dans `app/views/tournees.php`. |
| [x] | Formulaire de saisie : date et heure de fin |Mendrika| Fait | Champ `datetime-local` dans `app/views/tournees.php`. |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) |Mendrika| Fait | Champ `recette` dans `app/views/tournees.php`. |
| [x] | Formulaire de saisie : montant du carburant |Mendrika| Fait | Champ `carburant` dans `app/views/tournees.php`. |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début |Mendrika| Fait | Contrôles dans `TourneeModel` et trigger MySQL dans `database/create_tables.sql` ; test réel du trigger à effectuer sur MySQL. |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | 1. Liste par jour des motos et du livreur correspondant |Harena| Fait | Vue `v_journee_moto` et méthode `RapportModel::journalier()`. |
| [x] | 1.a Colonne « kilomètres effectués » |Mendrika| Fait | Calcul dans `v_tournee` à partir de la distance aller-retour. |
| [x] | 1.b Colonne « montant recette » |Mendrika| Fait | Présent dans la vue et le rapport journalier. |
| [x] | 1.c Colonne « montant carburant » |Mendrika| Fait | Présent dans la vue et le rapport journalier. |
| [x] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant |Harena| Fait | Requête SQL et page de bénéfice par moto. |
| [x] | 3. Total du montant bénéfice par jour |Harena| Fait | Requête SQL et page de bénéfice par jour. |
| [x] | 4. Tournées les plus rentables par jour |Mendrika| Fait | Classement journalier avec gestion des ex æquo dans `RapportModel`. |

Livrable présent : `database/requetes.sql` ; il contient également les requêtes sur les pannes et les salaires.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie d'une période de panne pour une moto |Mendrika| Fait | Formulaire `app/views/pannes.php` et validation dans `PanneModel`. |
| [x] | 1. Motos disponibles à une date donnée (non en panne à cette date) |Mendrika| Fait | Requête SQL et page `/rapports/disponibles`. |
| [x] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) |Mendrika| Fait | Calcul prévu avec prise en compte du chevauchement des mois et base de 25 jours. |
| [ ] | Cas testé : panne à cheval sur deux mois | | Bloquee | Cas présent dans les données (moto 2, du 30/10/2026 au 03/11/2026), mais exécution et résultat à vérifier dans MySQL. |
| [ ] | Résultats vérifiés à la main sur un exemple | | Bloquee | Faire un calcul manuel et le comparer au résultat retourné par la requête. |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie du versement minimum par moto |Harena| Fait | Formulaire `/parametres/versement`. |
| [x] | Versement du jour = total des recettes de la moto pour la journée |Harena| Fait | Calcul via `v_journee_moto` et `v_salaire_base`. |
| [x] | Règle : 25 % du versement si versement ≥ minimum |Mendrika| Fait | Taux haut historisé et utilisé dans `v_salaire_journalier`. |
| [x] | Règle : 8 % du versement si versement < minimum |Mendrika| Fait | Taux bas historisé et utilisé dans `v_salaire_journalier`. |
| [x] | Pourcentages (25 % et 8 %) modifiables depuis l'application |Mendrika| Fait | Formulaire `/parametres/taux`, avec dates d'effet. |
| [x] | Affichage du salaire journalier de chaque livreur |Harena| Fait | Page `/rapports/salaires`. |
| [ ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | |  À faire | Script `tests/verif_salaires.php` présent ; l'exécuter sur MySQL pour confirmer le résultat. |

Indice de conception : l'historique est conservé dans les tables de paramètres avec une date d'application.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Routes définies et documentées |Harena| Fait | Routes GET/POST définies dans `app/config/routes.php`. |
| [x] | Page liste journalière motos / livreurs (requête 1) |Harena| Fait | Vue `rapport_journalier.php`. |
| [x] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) |Mendrika| Fait | Vues `rapport_benefice_moto.php` et `rapport_benefice_jour.php`. |
| [x] | Page des tournées les plus rentables par jour (requête 4) |Mendrika| Fait | Vue `rapport_rentables.php`. |
| [x] | Pages pannes : saisie, motos disponibles, taux de pannes |Harena| Fait | Vues `pannes.php`, `rapport_disponibles.php` et `rapport_pannes.php`. |
| [x] | Page salaire journalier et page de paramétrage des pourcentages |Mendrika| Fait | Vues `rapport_salaires.php` et `parametres.php`. |
| [x] | Navigation entre les pages (menu) |Harena| Fait | Menu commun dans `app/views/layout.php`. |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Application testée de bout en bout avec le jeu de données | | À faire | Le code et les scripts de vérification existent, mais un test complet sur une instance MySQL n'est pas confirmé. |
| [x] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` |Harena| Fait | Tous ces fichiers sont présents dans l'archive corrigée ; schémas dans `docs/`. |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail | | En cours | Installation et membres du binôme documentés ; aucun identifiant/mot de passe de compte applicatif de test n'est fourni. |
| [ ] | Dernier commit poussé avant l'heure limite | | À faire | À vérifier sur GitHub. |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | | À faire | À valider par les deux membres. |

---

## Journal de bord

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| 14/12/2026 | Correction du TODO après comparaison avec l'archive `livraison-mysql-corrige`. | Tests MySQL réels non exécutés ou non vérifiables depuis les fichiers seuls. | Tester la connexion, lancer l'initialisation, vérifier les rapports et exécuter les scripts de contrôle. |
| | | | |
| | | | |
