<?php
namespace App\Models;

use InvalidArgumentException;
use App\Database\MySQLiDatabase;

/**
 * Versement minimum par moto et taux de salaire (25 % / 8 %).
 * Chaque modification AJOUTE une ligne datée : l'historique n'est jamais écrasé,
 * donc les salaires des jours passés ne changent pas.
 */
class ParametreModel
{
    public function __construct(private MySQLiDatabase $db) {}

    /** Historique complet des versements minimum. */
    public function historiqueVersements(): array
    {
        return $this->db->query(
            'SELECT vm.*, m.immatriculation FROM versement_minimum vm
             JOIN moto m ON m.id = vm.moto_id
             ORDER BY m.immatriculation, vm.date_effet DESC'
        )->fetchAll();
    }

    public function historiqueTaux(): array
    {
        return $this->db->query('SELECT * FROM taux_salaire ORDER BY date_effet DESC')->fetchAll();
    }

    public function definirVersement(int $motoId, int $montant, string $dateEffet): void
    {
        $this->verifierDate($dateEffet);
        if ($montant < 0) throw new InvalidArgumentException('Le montant doit être positif.');
        $this->db->prepare(
            'INSERT INTO versement_minimum (moto_id, montant, date_effet) VALUES (?,?,?)
             ON DUPLICATE KEY UPDATE montant = VALUES(montant)'
        )->execute([$motoId, $montant, $dateEffet]);
    }

    public function definirTaux(float $haut, float $bas, string $dateEffet): void
    {
        $this->verifierDate($dateEffet);
        foreach ([$haut, $bas] as $t) {
            if ($t < 0 || $t > 100) throw new InvalidArgumentException('Un taux doit être compris entre 0 et 100.');
        }
        $this->db->prepare(
            'INSERT INTO taux_salaire (taux_haut, taux_bas, date_effet) VALUES (?,?,?)
             ON DUPLICATE KEY UPDATE taux_haut = VALUES(taux_haut), taux_bas = VALUES(taux_bas)'
        )->execute([$haut, $bas, $dateEffet]);
    }

    private function verifierDate(string $d): void
    {
        if (!\DateTime::createFromFormat('Y-m-d', $d)) throw new InvalidArgumentException('Date d\'effet invalide.');
    }
}
