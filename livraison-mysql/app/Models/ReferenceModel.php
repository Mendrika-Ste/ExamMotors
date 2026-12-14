<?php
namespace App\Models;

use App\Database\MySQLiDatabase;

/** Listes de référence utilisées par les formulaires. */
class ReferenceModel
{
    public function __construct(private MySQLiDatabase $db) {}

    public function motos(): array
    {
        return $this->db->query('SELECT * FROM moto ORDER BY immatriculation')->fetchAll();
    }

    public function livreurs(): array
    {
        return $this->db->query('SELECT * FROM livreur ORDER BY nom')->fetchAll();
    }

    public function depots(): array
    {
        return $this->db->query('SELECT * FROM depot ORDER BY nom')->fetchAll();
    }

    public function zones(): array
    {
        return $this->db->query('SELECT * FROM zone ORDER BY nom')->fetchAll();
    }

    /** Dernier jour pour lequel on a des tournées (valeur par défaut des filtres de date). */
    public function dernierJour(): string
    {
        return (string) ($this->db->query('SELECT MAX(DATE(debut)) FROM tournee')->fetchColumn()
            ?: date('Y-m-d'));
    }
}
