# Coopérative de livraison à moto – version MySQL (explications détaillées)

PHP **Flight MVC** + **MySQL**, construit sur votre gabarit `flight-sqlite-demo` (on a remplacé SQLite par MySQL et ajusté le schéma à votre to-do).

## 0. Fichiers livrés (un fichier = un point de la to-do)

| Point de la to-do | Fichier |
|---|---|
| Règles de gestion listées | `docs/regles_gestion.md` |
| MCD dessiné | `docs/mcd.png` et `docs/mcd.pdf` (source : `docs/mcd.dot`) |
| Schéma des tables | `docs/schema_tables.png` / `.pdf` |
| Tables de référence, distance par couple, tournées, pannes, paramètres historisés | `database/create_tables.sql` |
| Données de test | `database/data_test.sql` |
| Les 7 requêtes de l'énoncé | `database/requetes.sql` |
| Création automatique de la base (`--vues` : recrée seulement les vues, sans perdre de données) | `database/init.php` |
| Les 5 vues seules (réparation d'une erreur 500 « table/vue absente ») | `database/vues.sql` |
| Diagnostic : base complète ? les 7 rapports s'exécutent-ils ? | `database/verifier.php` |
| Contrôle de complétude utilisé par l'accueil et les scripts | `app/Models/SchemaModel.php` |
| Projet Flight installé, structure MVC, connexion configurée | tout le dossier (`vendor/`, `app/`, `public/`, `app/config/config.php`) |
| Preuve « anciens salaires inchangés » | `tests/verif_salaires.php` |

## 1. Lancer le projet

Prérequis : PHP 8+ avec l'extension **pdo_mysql**, et un serveur MySQL démarré (XAMPP, WAMP, Laragon, MySQL Server...).

```bash
cd livraison-mysql
# Option A : script PHP
php database/init.php
# Option B : en ligne de commande MySQL ou import dans phpMyAdmin
mysql -u root -p < database/create_tables.sql
mysql -u root -p < database/data_test.sql

php -S localhost:8000 -t public      # puis http://localhost:8000   (login : admin / admin123)
```

La connexion se règle dans `app/config/config.php` : par défaut `127.0.0.1:3306`, utilisateur `root`, **mot de passe vide** (installation XAMPP), base `livraison_moto`. On peut aussi définir les variables d'environnement `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`.

### Problèmes fréquents
| Message | Solution |
|---|---|
| `could not find driver` | activer `extension=pdo_mysql` dans `php.ini` |
| `Access denied for user 'root'` | renseigner `DB_PASS` (ou le mot de passe dans `config.php`) |
| Erreur **1419** « You do not have the SUPER privilege and binary logging is enabled » à la création du trigger | lancer le script avec `root`, ou exécuter une fois `SET GLOBAL log_bin_trust_function_creators = 1;` |
| `Table ... doesn't exist` | relancer `php database/init.php` (⚠ efface les données) |
| **Erreur 500 sur un rapport alors que l'accueil s'affiche** (ex. `Table 'livraison_moto.v_journee_moto' doesn't exist`) | une **vue** manque. L'accueil affiche maintenant un bandeau rouge si la base est incomplète. Lancer `php database/init.php --vues` : les 5 vues sont recréées et **vos données sont conservées**. Détail : `php database/verifier.php` |
| Le script SQL s'arrête au trigger (erreur 1419) | les vues sont maintenant créées **avant** le trigger : l'application marche quand même. `init.php` ne s'arrête plus sur une erreur de trigger (simple avertissement) |
| Page « Erreur 500 » avec un détail technique | normal en développement ; `APP_DEBUG=0` masque le détail (l'erreur reste écrite dans le journal PHP) |

> Testé sur **MySQL 8.0** (mode strict, `ONLY_FULL_GROUP_BY` actif). Le SQL évite volontairement les CTE récursives et les fonctions de fenêtrage pour rester compatible avec MySQL 5.7 et MariaDB (non testés). Avant MySQL 8.0.16, les `CHECK` sont ignorés : les mêmes contrôles sont faits en PHP.

## 2. Ce qui change par rapport à la version SQLite

| Sujet | SQLite | MySQL |
|---|---|---|
| Connexion | fichier `app.sqlite` | serveur : DSN `mysql:host=...;dbname=...`, utilisateur, mot de passe |
| Types | dates en texte | vrais types `DATE`, `DATETIME`, `DECIMAL` |
| Moteur | — | `InnoDB` (clés étrangères et transactions) |
| Règle « un livreur ne change pas de moto dans la journée » | table `affectation` + `UNIQUE` | **trigger** `trg_tournee_regles` (+ contrôle PHP) |
| Tournée | liée à une `affectation` | contient directement **moto, livreur, dépôt, zone** (comme votre to-do) |
| Distance | table `trajet` | table `distance` + clé étrangère composite `(depot_id, zone_id)` |
| Jours de panne | CTE récursive | calcul par chevauchement avec le mois (`GREATEST` / `LEAST` / `DATEDIFF`) |
| « Tournées les plus rentables » | `RANK() OVER` | sous-requête `COUNT(*)` (même résultat, compatible partout) |
| Upsert | `ON CONFLICT` | `ON DUPLICATE KEY UPDATE` |

## 3. Le schéma (`create_tables.sql`)

Voir `docs/mcd.png` (modèle conceptuel) et `docs/schema_tables.png` (tables). Résumé :

- **Référence** : `moto`, `livreur`, `depot`, `zone`.
- **`distance(depot_id, zone_id, km)`** : une ligne par couple (dépôt, zone), `UNIQUE (depot_id, zone_id)`. `km` = distance de l'aller.
- **`tournee`** : `moto_id`, `livreur_id`, `depot_id`, `zone_id`, `debut`, `fin`, `recette`, `carburant`. La clé étrangère `(depot_id, zone_id) → distance` interdit un couple sans distance.
- **`panne(moto_id, date_debut, date_fin)`** : `date_fin` vide = panne en cours.
- **`versement_minimum(moto_id, montant, date_effet)`** et **`taux_salaire(taux_haut, taux_bas, date_effet)`** : **historisés**. On n'écrase jamais, on ajoute une ligne datée.
- **`nombre(0..119)`** : petite table utilitaire pour fabriquer la liste des mois (vue `v_mois`) sans CTE récursive.

### Le trigger (`trg_tournee_regles`)
Avant chaque insertion dans `tournee`, la base refuse (`SIGNAL SQLSTATE '45000'`) si :
1. le livreur conduit déjà **une autre moto** le même jour ;
2. la moto est déjà conduite par **un autre livreur** le même jour ;
3. la moto est **en panne** ce jour-là.

Ainsi la règle tient même si quelqu'un insère directement en SQL, hors de l'application. Les mêmes contrôles existent dans `TourneeModel` pour afficher un message clair.

### Les vues
| Vue | Une ligne = |
|---|---|
| `v_tournee` | une tournée (libellés, km aller+retour = `km × 2`, bénéfice = recette − carburant) |
| `v_journee_moto` | un (jour, moto, livreur) : nombre de tournées, km, recette, carburant, bénéfice |
| `v_mois` | un mois entre la première et la dernière donnée |
| `v_salaire_base` | un (jour, livreur) avec versement, **versement minimum et taux en vigueur ce jour-là** |
| `v_salaire_journalier` | idem + taux appliqué (25 % ou 8 %) et salaire |

## 4. Les 7 requêtes (`requetes.sql`)

1. **Liste par jour** : `SELECT jour, moto, livreur, km_effectues, recette, carburant FROM v_journee_moto`.
2. **Bénéfice par moto** : `LEFT JOIN` de `moto` sur `v_journee_moto`, `SUM(benefice)`, `GROUP BY m.id, m.immatriculation` (en MySQL strict, toute colonne affichée doit être dans le `GROUP BY`).
3. **Bénéfice par jour** : `SUM(benefice)` `GROUP BY jour`.
4. **Tournées les plus rentables par jour** : `rang = 1 + nombre de tournées du même jour plus rentables`. Rang 1 = la meilleure, les ex æquo gardent le même rang. Changer `rang <= 1` en `rang <= 3` donne le top 3.
5. **Motos disponibles** : `NOT EXISTS` d'une panne couvrant la date (`COALESCE(date_fin, '9999-12-31')` pour une panne en cours).
6. **Taux de pannes** : pour chaque (mois, moto), jours de panne dans le mois = `DATEDIFF(LEAST(fin_panne, fin_mois), GREATEST(debut_panne, debut_mois)) + 1`, puis `÷ 25 × 100`, plafonné à 100. Une panne à cheval sur deux mois est donc répartie correctement (30/10 → 03/11 : 2 jours en octobre, 3 en novembre).
7. **Salaire journalier** : `SELECT ... FROM v_salaire_journalier`.

Résultats avec les données de test (identiques à la version SQLite) :
bénéfice par moto `3456 TAC` 455 500 · `4567 TBD` 447 600 · `5678 TAE` 443 000 · `1234 TAB` 442 100 · `2345 TBC` 281 400 ;
pannes : `2345 TBC` 8 % (oct.) puis 12 % (nov.), `3456 TAC` 20 % (oct.), `4567 TBD` 8 % (nov.) ;
le 02/11, `4567 TBD` : versement 107 400 ≥ 50 000 → 25 % → **26 850 Ar** ; `1234 TAB` : 50 900 < 60 000 → 8 % → **4 072 Ar**.

## 5. Salaire et historique (dernière consigne)

Si l'on modifiait simplement « 25 » en « 30 » dans une table, les salaires **déjà payés** seraient recalculés avec le nouveau taux : faux. Solution : on **ajoute** une ligne `(taux_haut, taux_bas, date_effet)`. Pour un jour J, la vue prend la ligne **la plus récente dont `date_effet ≤ J`** :

```sql
(SELECT ts.taux_haut FROM taux_salaire ts
  WHERE ts.date_effet <= j.jour
  ORDER BY ts.date_effet DESC LIMIT 1) AS taux_haut
```
Le même principe s'applique au versement minimum de chaque moto.

**Preuve** : `php tests/verif_salaires.php` ajoute, dans une transaction annulée ensuite (`ROLLBACK`), de nouveaux taux (30 %/10 %) et un nouveau minimum à partir du 05/11, puis compare :
```
Jours antérieurs au 2026-11-05 : 13 lignes, TOUTES inchangées ✔
Lignes à partir du 2026-11-05 dont le salaire a changé : 18 (normal : nouveaux taux)
```

## 6. L'application (MVC Flight)

Dossiers du gabarit : `app/Controllers`, `app/Models`, `app/views`, `app/config` (les noms sont ceux de votre gabarit).

| URL | Rôle |
|---|---|
| `/tournees` (GET/POST) | liste et **saisie d'une tournée** : moto, livreur, dépôt, zone, début, fin, recette, carburant (la distance vient du couple dépôt/zone) |
| `/pannes` | noter une panne |
| `/parametres` | modifier les taux et versements minimums (avec date d'effet) |
| `/rapports/journalier`, `/benefice-moto`, `/benefice-jour`, `/rentables?top=N`, `/disponibles?date=...`, `/pannes`, `/salaires` | les 7 requêtes |

Chaîne d'une requête : `public/index.php` → `routes.php` → Contrôleur → Modèle (tout le SQL, requêtes **préparées PDO**) → Vue (`h()` échappe le HTML).

Messages d'erreur testés en conditions réelles : moto en panne, livreur qui change de moto, moto déjà prise par un autre livreur, chevauchement d'horaires, fin avant début, panne qui chevauche une autre.

## 7. Pour l'oral
1. « La tournée contient **une** moto et **un** livreur : ils ne changent pas en cours de tournée. Le changement d'un jour à l'autre est contrôlé par un **trigger**. »
2. « La distance est dans la table **`distance`**, une ligne par couple dépôt/zone ; la clé étrangère composite empêche une tournée sans distance. »
3. « Bénéfice = recette − carburant, calculé une seule fois dans une **vue**. »
4. « Le taux de pannes calcule les **jours de panne qui tombent dans chaque mois** (chevauchement), puis ÷ 25. »
5. « Taux et minimums sont **historisés par date d'effet** : modifier un taux n'altère jamais les salaires passés. »
