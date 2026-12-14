-- =====================================================================
--  vues.sql : recrée UNIQUEMENT les 5 vues (aucune donnée n'est touchée).
--  Utile si /rapports/... donne une erreur 500 « Table ... doesn't exist ».
--  Lancer :  php database/init.php --vues
--       ou :  mysql -u root -p < database/vues.sql
--  (Ces vues sont les mêmes que dans create_tables.sql.)
-- =====================================================================
USE livraison_moto;

DROP VIEW IF EXISTS v_salaire_journalier;
DROP VIEW IF EXISTS v_salaire_base;
DROP VIEW IF EXISTS v_mois;
DROP VIEW IF EXISTS v_journee_moto;
DROP VIEW IF EXISTS v_tournee;

-- Une ligne par tournée : libellés, km (aller + retour) et bénéfice.
CREATE VIEW v_tournee AS
SELECT t.id                     AS tournee_id,
       DATE(t.debut)            AS jour,
       m.id                     AS moto_id,
       m.immatriculation        AS immatriculation,
       l.id                     AS livreur_id,
       l.nom                    AS livreur,
       d.nom                    AS depot,
       z.nom                    AS zone,
       di.km                    AS distance_km,
       di.km * 2                AS km_effectues,
       t.debut, t.fin, t.recette, t.carburant,
       t.recette - t.carburant  AS benefice
FROM tournee t
JOIN moto     m  ON m.id = t.moto_id
JOIN livreur  l  ON l.id = t.livreur_id
JOIN depot    d  ON d.id = t.depot_id
JOIN zone     z  ON z.id = t.zone_id
JOIN distance di ON di.depot_id = t.depot_id AND di.zone_id = t.zone_id;

-- Une ligne par (jour, moto, livreur) : cumul des tournées du jour.
CREATE VIEW v_journee_moto AS
SELECT jour, moto_id, immatriculation, livreur_id, livreur,
       COUNT(*)       AS nb_tournees,
       SUM(km_effectues) AS km_effectues,
       SUM(recette)   AS recette,
       SUM(carburant) AS carburant,
       SUM(benefice)  AS benefice
FROM v_tournee
GROUP BY jour, moto_id, immatriculation, livreur_id, livreur;

-- Liste des mois à analyser : du mois de la 1re donnée jusqu'au mois de la dernière.
CREATE VIEW v_mois AS
SELECT DATE_FORMAT(DATE_ADD(d.premier, INTERVAL nb.n MONTH), '%Y-%m') AS mois,
       DATE_ADD(d.premier, INTERVAL nb.n MONTH)                       AS debut_mois,
       LAST_DAY(DATE_ADD(d.premier, INTERVAL nb.n MONTH))             AS fin_mois
FROM (SELECT CAST(DATE_FORMAT(MIN(x.jour), '%Y-%m-01') AS DATE) AS premier,
             MAX(x.jour) AS dernier
      FROM (SELECT DATE(debut) AS jour FROM tournee
            UNION ALL SELECT date_debut FROM panne
            UNION ALL SELECT COALESCE(date_fin, CURDATE()) FROM panne) x) d
JOIN nombre nb ON DATE_ADD(d.premier, INTERVAL nb.n MONTH) <= d.dernier;

-- Versement minimum et taux EN VIGUEUR le jour concerné (dernière ligne dont date_effet <= jour).
CREATE VIEW v_salaire_base AS
SELECT j.jour, j.moto_id, j.immatriculation, j.livreur_id, j.livreur,
       j.recette AS versement,                         -- versement = recettes de la moto du jour
       (SELECT vm.montant FROM versement_minimum vm
         WHERE vm.moto_id = j.moto_id AND vm.date_effet <= j.jour
         ORDER BY vm.date_effet DESC LIMIT 1)          AS versement_min,
       (SELECT ts.taux_haut FROM taux_salaire ts
         WHERE ts.date_effet <= j.jour
         ORDER BY ts.date_effet DESC LIMIT 1)          AS taux_haut,
       (SELECT ts.taux_bas FROM taux_salaire ts
         WHERE ts.date_effet <= j.jour
         ORDER BY ts.date_effet DESC LIMIT 1)          AS taux_bas
FROM v_journee_moto j;

-- Salaire journalier de chaque livreur : 25 % si versement >= minimum, 8 % sinon.
CREATE VIEW v_salaire_journalier AS
SELECT b.*,
       CASE WHEN b.versement_min IS NOT NULL AND b.versement >= b.versement_min
            THEN b.taux_haut ELSE b.taux_bas END AS taux_applique,
       ROUND(b.versement * CASE WHEN b.versement_min IS NOT NULL AND b.versement >= b.versement_min
                                THEN b.taux_haut ELSE b.taux_bas END / 100, 0) AS salaire
FROM v_salaire_base b;
