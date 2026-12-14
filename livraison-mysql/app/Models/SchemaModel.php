<?php
namespace App\Models;

use App\Database\MySQLiDatabase;
use Throwable;

/** Contrôle que la base est complète : tables, vues (et qu'elles se lisent sans erreur), trigger. */
class SchemaModel
{
    public const TABLES  = ['moto', 'livreur', 'depot', 'zone', 'distance', 'versement_minimum',
                            'taux_salaire', 'panne', 'tournee', 'nombre'];
    public const VUES    = ['v_tournee', 'v_journee_moto', 'v_mois', 'v_salaire_base', 'v_salaire_journalier'];
    public const TRIGGER = 'trg_tournee_regles';

    public function __construct(private MySQLiDatabase $db) {}

    /**
     * @return array{erreurs: string[], avertissements: string[], reparation: string}
     *  - erreurs : ce qui fait planter les pages (tables/vues absentes ou illisibles)
     *  - avertissements : ce qui manque sans empêcher l'application de tourner (trigger)
     *  - reparation : la commande à lancer pour réparer
     */
    public function problemes(): array
    {
        $erreurs = [];
        $avertissements = [];
        $reparation = '';

        $objets = [];
        $st = $this->db->query('SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()');
        foreach ($st->fetchAll(MYSQLI_NUM) as [$nom, $type]) {
            $objets[strtolower($nom)] = $type;
        }

        $tablesAbsentes = array_values(array_filter(self::TABLES, fn($t) => !isset($objets[$t])));
        if ($tablesAbsentes) {
            $erreurs[] = 'Tables manquantes : ' . implode(', ', $tablesAbsentes);
            $reparation = 'php database/init.php';
        }

        $vuesAbsentes = array_values(array_filter(self::VUES, fn($v) => !isset($objets[$v])));
        if ($vuesAbsentes) {
            $erreurs[] = 'Vues manquantes : ' . implode(', ', $vuesAbsentes);
            $reparation = $reparation ?: 'php database/init.php --vues';
        }

        foreach (self::VUES as $v) {
            if (!isset($objets[$v])) continue;
            try {
                $this->db->query("SELECT * FROM `$v` LIMIT 0")->closeCursor();
            } catch (Throwable $e) {
                $erreurs[] = "Vue illisible $v : " . $e->getMessage();
                $reparation = $reparation ?: 'php database/init.php --vues';
            }
        }

        $st = $this->db->prepare('SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = DATABASE() AND TRIGGER_NAME = ?');
        $st->execute([self::TRIGGER]);
        if (!(int) $st->fetchColumn()) {
            $avertissements[] = 'Trigger ' . self::TRIGGER . ' absent : la base ne vérifie plus « un livreur = une moto par jour » '
                              . 'ni « pas de tournée sur une moto en panne » (erreur 1419 à la création ? voir EXPLICATIONS.md).';
        }

        return ['erreurs' => $erreurs, 'avertissements' => $avertissements, 'reparation' => $reparation];
    }
}
