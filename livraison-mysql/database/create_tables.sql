-- =====================================================================
--  Coopérative de livraison à moto – Antananarivo        (MySQL 5.7+ / 8.x / MariaDB 10.3+)
--  Script : create_tables.sql
--  Lancer :  mysql -u root -p < database/create_tables.sql
--            (ou importer le fichier dans phpMyAdmin)
--  Conventions : montants en Ariary (INT) ; dates DATE / DATETIME ; moteur InnoDB.
-- =====================================================================
CREATE DATABASE IF NOT EXISTS livraison_moto
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE livraison_moto;

SET FOREIGN_KEY_CHECKS = 0;
DROP VIEW  IF EXISTS v_salaire_journalier;
DROP VIEW  IF EXISTS v_salaire_base;
DROP VIEW  IF EXISTS v_mois;
DROP VIEW  IF EXISTS v_journee_moto;
DROP VIEW  IF EXISTS v_tournee;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS versement_minimum;
DROP TABLE IF EXISTS taux_salaire;
DROP TABLE IF EXISTS distance;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;
DROP TABLE IF EXISTS nombre;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- 1) TABLES DE RÉFÉRENCE : motos, livreurs, dépôts, zones de livraison
-- ---------------------------------------------------------------------
CREATE TABLE moto (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation  VARCHAR(20) NOT NULL,
    modele           VARCHAR(60) NULL,
    CONSTRAINT uq_moto_immat UNIQUE (immatriculation)
) ENGINE = InnoDB;

CREATE TABLE livreur (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nom  VARCHAR(100) NOT NULL
) ENGINE = InnoDB;

CREATE TABLE depot (                         -- point A : départ et retour
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nom  VARCHAR(100) NOT NULL,
    CONSTRAINT uq_depot_nom UNIQUE (nom)
) ENGINE = InnoDB;

CREATE TABLE zone (                          -- point B : zone de livraison
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nom  VARCHAR(100) NOT NULL,
    CONSTRAINT uq_zone_nom UNIQUE (nom)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- 2) DISTANCE EN KM PAR COUPLE (dépôt de départ, zone de livraison)
--    km = distance de l'ALLER ; le RETOUR fait la même distance
--    => kilomètres effectués par tournée = km * 2
-- ---------------------------------------------------------------------
CREATE TABLE distance (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    depot_id  INT NOT NULL,
    zone_id   INT NOT NULL,
    km        DECIMAL(6,2) NOT NULL,
    CONSTRAINT uq_distance_couple UNIQUE (depot_id, zone_id),   -- une seule distance par couple
    CONSTRAINT fk_distance_depot FOREIGN KEY (depot_id) REFERENCES depot(id),
    CONSTRAINT fk_distance_zone  FOREIGN KEY (zone_id)  REFERENCES zone(id),
    CONSTRAINT ck_distance_km CHECK (km > 0)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- 3) PARAMÈTRES DU SALAIRE (HISTORISÉS : on ajoute une ligne datée,
--    on ne modifie jamais une ancienne valeur)
-- ---------------------------------------------------------------------
CREATE TABLE versement_minimum (             -- versement minimum PAR MOTO
    id          INT AUTO_INCREMENT PRIMARY KEY,
    moto_id     INT NOT NULL,
    montant     INT NOT NULL,
    date_effet  DATE NOT NULL,
    CONSTRAINT uq_vm UNIQUE (moto_id, date_effet),
    CONSTRAINT fk_vm_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT ck_vm_montant CHECK (montant >= 0)
) ENGINE = InnoDB;

CREATE TABLE taux_salaire (                  -- les pourcentages 25 % et 8 %
    id          INT AUTO_INCREMENT PRIMARY KEY,
    taux_haut   DECIMAL(5,2) NOT NULL,       -- versement >= minimum  (25 %)
    taux_bas    DECIMAL(5,2) NOT NULL,       -- versement <  minimum  (8 %)
    date_effet  DATE NOT NULL,
    CONSTRAINT uq_taux_date UNIQUE (date_effet),
    CONSTRAINT ck_taux_haut CHECK (taux_haut BETWEEN 0 AND 100),
    CONSTRAINT ck_taux_bas  CHECK (taux_bas  BETWEEN 0 AND 100)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- 4) PANNES DE MOTO (date de début, date de fin ; fin NULL = en cours)
-- ---------------------------------------------------------------------
CREATE TABLE panne (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    moto_id     INT NOT NULL,
    date_debut  DATE NOT NULL,
    date_fin    DATE NULL,
    CONSTRAINT fk_panne_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT ck_panne_dates CHECK (date_fin IS NULL OR date_fin >= date_debut),
    INDEX idx_panne_moto (moto_id, date_debut)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- 5) TOURNÉES : début, fin, recette, carburant, moto, livreur, dépôt, zone
--    Une tournée a UNE moto et UN livreur => ils ne changent jamais en cours de tournée.
--    La clé étrangère (depot_id, zone_id) -> distance impose que le couple
--    dépôt/zone ait une distance définie.
-- ---------------------------------------------------------------------
CREATE TABLE tournee (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    moto_id     INT NOT NULL,
    livreur_id  INT NOT NULL,
    depot_id    INT NOT NULL,
    zone_id     INT NOT NULL,
    debut       DATETIME NOT NULL,
    fin         DATETIME NOT NULL,
    recette     INT NOT NULL DEFAULT 0,      -- frais de livraison encaissés (Ar)
    carburant   INT NOT NULL DEFAULT 0,      -- carburant dépensé (Ar)
    CONSTRAINT fk_tournee_moto    FOREIGN KEY (moto_id)    REFERENCES moto(id),
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    CONSTRAINT fk_tournee_depot   FOREIGN KEY (depot_id)   REFERENCES depot(id),
    CONSTRAINT fk_tournee_zone    FOREIGN KEY (zone_id)    REFERENCES zone(id),
    CONSTRAINT fk_tournee_distance FOREIGN KEY (depot_id, zone_id) REFERENCES distance(depot_id, zone_id),
    CONSTRAINT ck_tournee_dates   CHECK (fin > debut),
    CONSTRAINT ck_tournee_montants CHECK (recette >= 0 AND carburant >= 0),
    INDEX idx_tournee_debut (debut),
    INDEX idx_tournee_moto (moto_id, debut),
    INDEX idx_tournee_livreur (livreur_id, debut)
) ENGINE = InnoDB;

-- Petite table utilitaire 0..119 : sert à fabriquer la liste des mois (vue v_mois)
CREATE TABLE nombre (
    n INT PRIMARY KEY
) ENGINE = InnoDB;
INSERT INTO nombre (n) VALUES (0),(1),(2),(3),(4),(5),(6),(7),(8),(9),(10),(11),(12),(13),(14),(15),(16),(17),(18),(19),(20),(21),(22),(23),(24),(25),(26),(27),(28),(29),(30),(31),(32),(33),(34),(35),(36),(37),(38),(39),(40),(41),(42),(43),(44),(45),(46),(47),(48),(49),(50),(51),(52),(53),(54),(55),(56),(57),(58),(59),(60),(61),(62),(63),(64),(65),(66),(67),(68),(69),(70),(71),(72),(73),(74),(75),(76),(77),(78),(79),(80),(81),(82),(83),(84),(85),(86),(87),(88),(89),(90),(91),(92),(93),(94),(95),(96),(97),(98),(99),(100),(101),(102),(103),(104),(105),(106),(107),(108),(109),(110),(111),(112),(113),(114),(115),(116),(117),(118),(119);

-- =====================================================================
--  VUES (les requêtes de l'énoncé s'appuient dessus)
-- =====================================================================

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

-- ---------------------------------------------------------------------
-- ATTENTION : le trigger est placé EN DERNIER. S'il échoue (erreur 1419 : droits SUPER / log_bin),
-- les tables et les vues sont déjà créées et l'application fonctionne ; seule la règle du trigger manque.
-- 7) RÈGLE DE GESTION appliquée par la base : TRIGGER sur tournee
--    - un livreur ne change pas de moto au cours d'une même journée ;
--    - une moto n'a qu'un livreur par jour (le versement est calculé par moto et par jour) ;
--    - une moto en panne ne peut pas faire de tournée.
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_tournee_regles;
DELIMITER $$
CREATE TRIGGER trg_tournee_regles
BEFORE INSERT ON tournee
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM tournee t
               WHERE t.livreur_id = NEW.livreur_id
                 AND DATE(t.debut) = DATE(NEW.debut)
                 AND t.moto_id <> NEW.moto_id) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Ce jour-là, ce livreur conduit déjà une autre moto : il ne peut pas en changer.';
    END IF;

    IF EXISTS (SELECT 1 FROM tournee t
               WHERE t.moto_id = NEW.moto_id
                 AND DATE(t.debut) = DATE(NEW.debut)
                 AND t.livreur_id <> NEW.livreur_id) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Ce jour-là, cette moto est déjà conduite par un autre livreur.';
    END IF;

    IF EXISTS (SELECT 1 FROM panne p
               WHERE p.moto_id = NEW.moto_id
                 AND DATE(NEW.debut) BETWEEN p.date_debut AND COALESCE(p.date_fin, DATE '9999-12-31')) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Cette moto est en panne à cette date.';
    END IF;
END$$
DELIMITER ;
