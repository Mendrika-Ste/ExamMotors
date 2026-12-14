# Règles de gestion – Coopérative de livraison à moto (Antananarivo)

Chaque règle indique **où elle est appliquée** : dans la structure de la base (contrainte), par le **trigger**, ou dans l'application PHP (message clair avant d'écrire en base).

## A. Organisation du travail

| N° | Règle | Appliquée par |
|----|-------|---------------|
| RG1 | La coopérative possède plusieurs **motos** et plusieurs **livreurs**. | tables `moto`, `livreur` |
| RG2 | Une **tournée** est un départ d'un **dépôt A** vers une **zone de livraison B** (**ALLER**), suivi du **RETOUR** au dépôt. | table `tournee` (`depot_id`, `zone_id`) |
| RG3 | Une tournée est faite par **une seule moto** et **un seul livreur** : ils **ne changent jamais en cours de tournée**. | `tournee.moto_id` et `tournee.livreur_id` (une valeur chacun) |
| RG4 | Un livreur **peut changer de moto d'un jour à l'autre**, mais pas au cours d'une même journée. | **trigger** `trg_tournee_regles` + contrôle PHP |
| RG5 | Une moto n'a **qu'un livreur par jour** (le versement est calculé par moto et par jour). | **trigger** + contrôle PHP |
| RG6 | Une moto **en panne** ne peut pas faire de tournée. | **trigger** + contrôle PHP |
| RG7 | Une moto ne peut pas faire **deux tournées en même temps**. | contrôle PHP (chevauchement d'horaires) |

## B. Données saisies par tournée

| N° | Règle | Appliquée par |
|----|-------|---------------|
| RG8 | On saisit pour chaque tournée : **date/heure de début**, **date/heure de fin**, **recette** (frais de livraison encaissés), **carburant**. | colonnes de `tournee` |
| RG9 | La **fin** est strictement après le **début**. | `CHECK (fin > debut)` + PHP |
| RG10 | Recette et carburant sont **positifs ou nuls** (en Ariary, entiers). | `CHECK` + PHP |
| RG11 | La **distance en km** n'est pas saisie : elle est **connue à l'avance** pour chaque couple (dépôt, zone). Il n'existe qu'une distance par couple. | table `distance`, `UNIQUE (depot_id, zone_id)` |
| RG12 | Une tournée ne peut concerner qu'un couple (dépôt, zone) **qui a une distance définie**. | clé étrangère composite `(depot_id, zone_id) → distance` |
| RG13 | **Kilomètres effectués** par une tournée = distance × 2 (aller + retour). | vue `v_tournee` |
| RG14 | **Bénéfice** d'une tournée = recette − carburant. | vue `v_tournee` |

## C. Pannes

| N° | Règle | Appliquée par |
|----|-------|---------------|
| RG15 | Une panne est une **période** (date de début, date de fin) liée à une moto. Une panne sans date de fin est **en cours**. | table `panne` |
| RG16 | `date_fin` ≥ `date_debut`. | `CHECK` + PHP |
| RG17 | Deux pannes de la **même moto** ne se chevauchent pas (sinon des jours seraient comptés en double). | contrôle PHP |
| RG18 | Une moto est **disponible** à une date si aucune panne ne couvre cette date. | requête 5 |
| RG19 | **Taux de pannes** d'une moto pour un mois = jours de panne du mois ÷ **25 jours de travail** × 100 (plafonné à 100 %). | requête 6 |

## D. Salaire du livreur

| N° | Règle | Appliquée par |
|----|-------|---------------|
| RG20 | Un **versement minimum** est défini **par moto**. | table `versement_minimum` |
| RG21 | Le **versement** d'un livreur pour un jour = **total des recettes de sa moto** ce jour-là. | vue `v_journee_moto` |
| RG22 | Si versement ≥ versement minimum → le livreur gagne **25 %** du versement ; sinon **8 %**. | vue `v_salaire_journalier` |
| RG23 | Les pourcentages (25 %, 8 %) et les versements minimums sont **modifiables**. | écran « Paramètres » |
| RG24 | Après une modification, les **salaires des jours passés ne changent pas** : les paramètres sont **historisés** avec une **date d'effet** ; un jour est calculé avec les valeurs en vigueur ce jour-là. | `taux_salaire.date_effet`, `versement_minimum.date_effet` |
| RG25 | Le salaire est arrondi à l'Ariary (pas de centimes). | `ROUND(..., 0)` |

## E. Hypothèses d'interprétation (à confirmer)

- La distance donnée dans le sujet est celle de l'**aller** (d'où ×2 pour les km effectués).
- « Disponible » = non en panne à la date demandée.
- Une tournée qui passe minuit est rattachée au **jour de son début**.
- Une moto sans versement minimum défini à une date est payée au taux bas.
