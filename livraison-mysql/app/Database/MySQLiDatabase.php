<?php
namespace App\Database;

use mysqli;
use mysqli_sql_exception;
use RuntimeException;

/** Connexion MySQL utilisant exclusivement l'extension native MySQLi. */
class MySQLiDatabase
{
    private mysqli $connexion;

    public function __construct(string $host, string $user, string $password, string $database = '', int $port = 3306)
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connexion = new mysqli($host, $user, $password, $database !== '' ? $database : null, $port);
        $this->connexion->set_charset('utf8mb4');
    }

    public function query(string $sql): MySQLiResult
    {
        $resultat = $this->connexion->query($sql);
        return new MySQLiResult($resultat instanceof \mysqli_result ? $resultat : null);
    }

    public function prepare(string $sql): MySQLiStatement
    {
        return new MySQLiStatement($this->connexion->prepare($sql));
    }

    public function exec(string $sql): int
    {
        $this->connexion->query($sql);
        return $this->connexion->affected_rows;
    }

    public function beginTransaction(): bool { return $this->connexion->begin_transaction(); }
    public function commit(): bool { return $this->connexion->commit(); }
    public function rollBack(): bool { return $this->connexion->rollback(); }
    public function close(): void { $this->connexion->close(); }
}

class MySQLiStatement
{
    private ?\mysqli_result $resultat = null;

    public function __construct(private \mysqli_stmt $statement) {}

    /** Exécute une requête préparée avec ses paramètres. */
    public function execute(array $parametres = []): bool
    {
        if ($parametres) {
            $types = '';
            $valeurs = [];
            foreach ($parametres as $valeur) {
                if (is_int($valeur)) $types .= 'i';
                elseif (is_float($valeur)) $types .= 'd';
                else $types .= 's';
                $valeurs[] = $valeur;
            }
            $references = [];
            foreach ($valeurs as $i => &$valeur) $references[$i] = &$valeur;
            unset($valeur);
            $this->statement->bind_param($types, ...$references);
        }
        $ok = $this->statement->execute();
        $this->resultat = $this->statement->get_result();
        return $ok;
    }

    public function fetchAll(int $mode = MYSQLI_ASSOC): array
    {
        return $this->resultat ? $this->resultat->fetch_all($mode) : [];
    }

    public function fetchColumn(int $colonne = 0): mixed
    {
        if (!$this->resultat) return false;
        $ligne = $this->resultat->fetch_array(MYSQLI_NUM);
        return $ligne === null ? false : ($ligne[$colonne] ?? false);
    }

    public function closeCursor(): bool
    {
        if ($this->resultat) $this->resultat->free();
        return $this->statement->free_result() === null;
    }
}

class MySQLiResult
{
    public function __construct(private ?\mysqli_result $resultat) {}
    public function fetchAll(int $mode = MYSQLI_ASSOC): array
    {
        return $this->resultat ? $this->resultat->fetch_all($mode) : [];
    }
    public function fetchColumn(int $colonne = 0): mixed
    {
        if (!$this->resultat) return false;
        $ligne = $this->resultat->fetch_array(MYSQLI_NUM);
        return $ligne === null ? false : ($ligne[$colonne] ?? false);
    }
    public function closeCursor(): bool
    {
        if ($this->resultat) $this->resultat->free();
        return true;
    }
}
