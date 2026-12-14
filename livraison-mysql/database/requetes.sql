-- =====================================================================
--  Les 7 requêtes de l'énoncé (MySQL).
--  Lancer :  mysql -u root -p livraison_moto < database/requetes.sql
--  Les paramètres (date, top N...) sont écrits en dur pour tester à la main.
-- =====================================================================
USE livraison_moto;

-- ---- 1. Liste par jour des motos et du livreur correspondant ---------
--  a. kilomètres effectués  b. montant recette  c. montant carburant
SELECT jour, immatriculation AS moto, livreur,
       km_effectues, recette, carburant
FROM v_journee_moto
ORDER BY jour, immatriculation;

-- ---- 2. Total du bénéfice par moto -----------------------------------
SELECT m.immatriculation AS moto,
       COALESCE(SUM(j.benefice), 0) AS benefice_total
FROM moto m
LEFT JOIN v_journee_moto j ON j.moto_id = m.id
GROUP BY m.id, m.immatriculation
ORDER BY benefice_total DESC;

-- ---- 3. Total du bénéfice par jour -----------------------------------
SELECT jour, SUM(benefice) AS benefice_total
FROM v_journee_moto
GROUP BY jour
ORDER BY jour;

-- ---- 4. Tournées les plus rentables par jour -------------------------
--  rang = 1 + (nombre de tournées du MÊME jour plus rentables que celle-ci).
--  La meilleure a donc le rang 1 ; les ex æquo ont le même rang.
--  Remplacer "rang <= 1" par "rang <= 3" pour obtenir le top 3 de chaque jour.
SELECT jour, rang, immatriculation AS moto, livreur, depot, zone,
       debut, recette, carburant, benefice
FROM (
    SELECT v.*,
           1 + (SELECT COUNT(*) FROM v_tournee v2
                WHERE v2.jour = v.jour AND v2.benefice > v.benefice) AS rang
    FROM v_tournee v
) AS classement
WHERE rang <= 1
ORDER BY jour, rang, immatriculation;

-- ---- 5. Motos disponibles à une date donnée (ici 2026-11-03) ---------
SELECT m.id, m.immatriculation, m.modele
FROM moto m
WHERE NOT EXISTS (
    SELECT 1 FROM panne p
    WHERE p.moto_id = m.id
      AND '2026-11-03' BETWEEN p.date_debut AND COALESCE(p.date_fin, DATE '9999-12-31')
)
ORDER BY m.immatriculation;

-- ---- 6. Taux de pannes par mois et par moto (25 jours de travail/mois)
--  Pour chaque (mois, moto) : on compte les jours de panne qui tombent DANS le mois
--  = de GREATEST(début panne, 1er du mois) à LEAST(fin panne, dernier du mois), bornes incluses.
SELECT mois, moto, jours_panne,
       LEAST(100, ROUND(jours_panne * 100 / 25, 2)) AS taux_panne_pct
FROM (
    SELECT mo.mois, m.immatriculation AS moto,
           COALESCE(SUM(GREATEST(0,
               DATEDIFF(LEAST(COALESCE(p.date_fin, CURDATE()), mo.fin_mois),
                        GREATEST(p.date_debut, mo.debut_mois)) + 1)), 0) AS jours_panne
    FROM v_mois mo
    CROSS JOIN moto m
    LEFT JOIN panne p
           ON p.moto_id = m.id
          AND p.date_debut <= mo.fin_mois
          AND COALESCE(p.date_fin, CURDATE()) >= mo.debut_mois
    GROUP BY mo.mois, mo.debut_mois, mo.fin_mois, m.id, m.immatriculation
) AS t
ORDER BY mois, moto;

-- ---- 7. Salaire journalier de chaque livreur -------------------------
SELECT jour, livreur, immatriculation AS moto,
       versement, versement_min, taux_applique, salaire
FROM v_salaire_journalier
ORDER BY jour, livreur;
