<?php
namespace App\Models;

use InvalidArgumentException;
use App\Database\MySQLiDatabase;

class PanneModel
{
    public function __construct(private MySQLiDatabase $db) {}

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT p.*, m.immatriculation FROM panne p JOIN moto m ON m.id = p.moto_id
             ORDER BY p.date_debut DESC'
        )->fetchAll();
    }

    /** $dateFin vide = panne encore en cours. */
    public function creer(int $motoId, string $dateDebut, ?string $dateFin): void
    {
        $dateFin = ($dateFin === '' || $dateFin === null) ? null : $dateFin;
        foreach ([$dateDebut, $dateFin] as $d) {
            if ($d !== null && !\DateTime::createFromFormat('Y-m-d', $d)) {
                throw new InvalidArgumentException('Date invalide.');
            }
        }
        if ($dateFin !== null && $dateFin < $dateDebut) {
            throw new InvalidArgumentException('La date de fin doit être après la date de début.');
        }
        // Deux pannes de la même moto ne doivent pas se chevaucher (sinon le taux de pannes compterait des jours en double)
        $st = $this->db->prepare(
            'SELECT 1 FROM panne WHERE moto_id = ?
               AND date_debut <= COALESCE(?, DATE \'9999-12-31\')
               AND COALESCE(date_fin, DATE \'9999-12-31\') >= ? LIMIT 1');
        $st->execute([$motoId, $dateFin, $dateDebut]);
        if ($st->fetchColumn()) {
            throw new InvalidArgumentException('Cette moto a déjà une panne enregistrée qui chevauche cette période.');
        }
        $this->db->prepare('INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (?,?,?)')
            ->execute([$motoId, $dateDebut, $dateFin]);
    }
}
