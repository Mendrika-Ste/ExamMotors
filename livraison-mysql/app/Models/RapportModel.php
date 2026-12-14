<?php
namespace App\Models;

use App\Database\MySQLiDatabase;

/** Les 7 requêtes de l'énoncé (mêmes SQL que database/requetes.sql). */
class RapportModel
{
    public function __construct(private MySQLiDatabase $db) {}

    /** 1. Par jour : moto, livreur, km, recette, carburant. */
    public function journalier(): array
    {
        return $this->db->query(
            'SELECT jour, immatriculation, livreur, nb_tournees, km_effectues, recette, carburant
             FROM v_journee_moto ORDER BY jour, immatriculation'
        )->fetchAll();
    }

    /** 2. Bénéfice total par moto. */
    public function beneficeParMoto(): array
    {
        return $this->db->query(
            'SELECT m.immatriculation, COALESCE(SUM(j.recette),0) AS recette,
                    COALESCE(SUM(j.carburant),0) AS carburant, COALESCE(SUM(j.benefice),0) AS benefice
             FROM moto m LEFT JOIN v_journee_moto j ON j.moto_id = m.id
             GROUP BY m.id, m.immatriculation ORDER BY benefice DESC'
        )->fetchAll();
    }

    /** 3. Bénéfice total par jour. */
    public function beneficeParJour(): array
    {
        return $this->db->query(
            'SELECT jour, SUM(recette) AS recette, SUM(carburant) AS carburant, SUM(benefice) AS benefice
             FROM v_journee_moto GROUP BY jour ORDER BY jour'
        )->fetchAll();
    }

    /** 4. Les $top tournées les plus rentables de chaque jour (ex æquo inclus). */
    public function tourneesRentables(int $top = 1): array
    {
        $st = $this->db->prepare(
            'SELECT jour, rang, immatriculation, livreur, depot, zone, debut, fin, recette, carburant, benefice
             FROM (SELECT v.*,
                          1 + (SELECT COUNT(*) FROM v_tournee v2
                               WHERE v2.jour = v.jour AND v2.benefice > v.benefice) AS rang
                   FROM v_tournee v) AS classement
             WHERE rang <= ? ORDER BY jour, rang, immatriculation');
        $st->execute([max(1, $top)]);
        return $st->fetchAll();
    }

    /** 5. Motos non en panne à la date donnée (+ livreur qui la conduit ce jour-là, s'il y en a un). */
    public function motosDisponibles(string $date): array
    {
        $st = $this->db->prepare(
            'SELECT m.id, m.immatriculation, m.modele,
                    (SELECT l.nom FROM tournee t JOIN livreur l ON l.id = t.livreur_id
                      WHERE t.moto_id = m.id AND DATE(t.debut) = ? LIMIT 1) AS livreur_du_jour
             FROM moto m
             WHERE NOT EXISTS (SELECT 1 FROM panne p WHERE p.moto_id = m.id
                               AND ? BETWEEN p.date_debut AND COALESCE(p.date_fin, DATE \'9999-12-31\'))
             ORDER BY m.immatriculation');
        $st->execute([$date, $date]);
        return $st->fetchAll();
    }

    /** 6. Taux de pannes par mois et par moto, en % de $joursParMois jours de travail. */
    public function tauxPannes(int $joursParMois): array
    {
        $st = $this->db->prepare(
            'SELECT mois, moto, jours_panne,
                    LEAST(100, ROUND(jours_panne * 100 / CAST(? AS DECIMAL(5,2)), 2)) AS taux_panne_pct
             FROM (
                 SELECT mo.mois, m.immatriculation AS moto,
                        COALESCE(SUM(GREATEST(0,
                            DATEDIFF(LEAST(COALESCE(p.date_fin, CURDATE()), mo.fin_mois),
                                     GREATEST(p.date_debut, mo.debut_mois)) + 1)), 0) AS jours_panne
                 FROM v_mois mo CROSS JOIN moto m
                 LEFT JOIN panne p ON p.moto_id = m.id
                                  AND p.date_debut <= mo.fin_mois
                                  AND COALESCE(p.date_fin, CURDATE()) >= mo.debut_mois
                 GROUP BY mo.mois, mo.debut_mois, mo.fin_mois, m.id, m.immatriculation
             ) AS t
             ORDER BY mois, moto');
        $st->execute([$joursParMois]);
        return $st->fetchAll();
    }

    /** 7. Salaire journalier de chaque livreur (taux en vigueur le jour concerné). */
    public function salaires(): array
    {
        return $this->db->query(
            'SELECT jour, livreur, immatriculation, versement, versement_min, taux_applique, salaire
             FROM v_salaire_journalier ORDER BY jour, livreur'
        )->fetchAll();
    }
}
