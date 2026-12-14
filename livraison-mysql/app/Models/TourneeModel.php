<?php
namespace App\Models;

use InvalidArgumentException;
use App\Database\MySQLiDatabase;
use mysqli_sql_exception;

/** Saisie et lecture des tournées. */
class TourneeModel
{
    public function __construct(private MySQLiDatabase $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM v_tournee ORDER BY debut DESC, tournee_id DESC')->fetchAll();
    }

    /**
     * Enregistre une tournée. Lève InvalidArgumentException (message affichable) si une règle est violée.
     * Les règles sont vérifiées ICI pour donner un message clair, ET par la base (trigger + contraintes)
     * qui reste la protection finale.
     * $debut / $fin : format du champ HTML datetime-local « 2026-11-02T08:30 ».
     */
    public function creer(int $motoId, int $livreurId, int $depotId, int $zoneId,
                          string $debut, string $fin, int $recette, int $carburant): void
    {
        $debut = $this->normaliser($debut, 'début');
        $fin   = $this->normaliser($fin, 'fin');
        if ($fin <= $debut)                 throw new InvalidArgumentException('La fin doit être après le début.');
        if ($recette < 0 || $carburant < 0) throw new InvalidArgumentException('Les montants ne peuvent pas être négatifs.');

        $jour = substr($debut, 0, 10);

        // Règle : le couple dépôt/zone doit avoir une distance définie
        $st = $this->db->prepare('SELECT 1 FROM distance WHERE depot_id = ? AND zone_id = ?');
        $st->execute([$depotId, $zoneId]);
        if (!$st->fetchColumn()) throw new InvalidArgumentException('Aucune distance n\'est définie pour ce couple dépôt / zone.');

        // Règle : moto en panne ce jour-là -> refus
        $st = $this->db->prepare('SELECT 1 FROM panne WHERE moto_id = ? AND ? BETWEEN date_debut AND COALESCE(date_fin, DATE \'9999-12-31\')');
        $st->execute([$motoId, $jour]);
        if ($st->fetchColumn()) throw new InvalidArgumentException('Cette moto est en panne à cette date.');

        // Règle : le livreur ne change pas de moto dans la journée
        $st = $this->db->prepare('SELECT 1 FROM tournee WHERE livreur_id = ? AND DATE(debut) = ? AND moto_id <> ? LIMIT 1');
        $st->execute([$livreurId, $jour, $motoId]);
        if ($st->fetchColumn()) throw new InvalidArgumentException('Ce jour-là, ce livreur conduit déjà une autre moto : il ne peut pas en changer.');

        // Règle : une moto n'a qu'un livreur par jour
        $st = $this->db->prepare('SELECT 1 FROM tournee WHERE moto_id = ? AND DATE(debut) = ? AND livreur_id <> ? LIMIT 1');
        $st->execute([$motoId, $jour, $livreurId]);
        if ($st->fetchColumn()) throw new InvalidArgumentException('Ce jour-là, cette moto est déjà conduite par un autre livreur.');

        // Règle : pas de chevauchement de deux tournées de la même moto
        $st = $this->db->prepare('SELECT 1 FROM tournee WHERE moto_id = ? AND debut < ? AND fin > ? LIMIT 1');
        $st->execute([$motoId, $fin, $debut]);
        if ($st->fetchColumn()) throw new InvalidArgumentException('Cette moto a déjà une tournée qui chevauche ces horaires.');

        try {
            $this->db->prepare(
                'INSERT INTO tournee (moto_id, livreur_id, depot_id, zone_id, debut, fin, recette, carburant)
                 VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$motoId, $livreurId, $depotId, $zoneId, $debut, $fin, $recette, $carburant]);
        } catch (mysqli_sql_exception $e) {
            // Message du trigger (SQLSTATE 45000) ou d'une contrainte : on le remonte tel quel à l'écran
            if ($e->getSqlState() === '45000') throw new InvalidArgumentException($e->getMessage());
            throw new InvalidArgumentException('Enregistrement refusé par la base : données incohérentes.');
        }
    }

    private function normaliser(string $valeur, string $nom): string
    {
        $d = \DateTime::createFromFormat('Y-m-d\TH:i', $valeur) ?: \DateTime::createFromFormat('Y-m-d H:i', $valeur);
        if (!$d) throw new InvalidArgumentException("Date/heure de $nom invalide.");
        return $d->format('Y-m-d H:i:00');
    }
}
