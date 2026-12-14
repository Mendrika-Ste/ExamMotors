<?php
// Crée la base MySQL.
// Usage :  php database/init.php            schéma + données de test (insert_data.sql)   (⚠ EFFACE les tables existantes)
//          php database/init.php --vide     schéma seul                (⚠ EFFACE aussi)
//          php database/init.php --vues     recrée seulement les 5 vues (vos données sont conservées)
$config = require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/Database/MySQLiDatabase.php';
require __DIR__ . '/../app/Models/SchemaModel.php';

try {
    // Connexion sans sélectionner de base : create_tables.sql crée puis sélectionne livraison_moto.
    $db = new App\Database\MySQLiDatabase($config['db_host'], $config['db_user'], $config['db_pass'], '', $config['db_port']);
} catch (mysqli_sql_exception $e) {
    fwrite(STDERR, "Connexion MySQL impossible : " . $e->getMessage() . "\n"
        . "Vérifier que MySQL est démarré et les variables DB_USER / DB_PASS.\n");
    exit(1);
}

/**
 * Exécute un fichier .sql instruction par instruction (gère les lignes « DELIMITER $$ » des triggers).
 * Une erreur sur un TRIGGER n'est qu'un avertissement (droits SUPER / log_bin...) : on continue,
 * pour que les tables et les vues soient quand même créées. Toute autre erreur arrête le script.
 */
function executer_fichier(App\Database\MySQLiDatabase $db, string $fichier): int
{
    $delimiteur = ';';
    $instruction = '';
    $nb = 0;
    foreach (file($fichier, FILE_IGNORE_NEW_LINES) as $ligne) {
        $t = trim($ligne);
        if ($instruction === '' && ($t === '' || strpos($t, '--') === 0)) continue;       // commentaires
        if (stripos($t, 'DELIMITER ') === 0) { $delimiteur = trim(substr($t, 10)); continue; }
        $instruction .= $ligne . "\n";
        if (substr(rtrim($instruction), -strlen($delimiteur)) === $delimiteur) {
            $sql = substr(rtrim($instruction), 0, -strlen($delimiteur));
            try {
                $db->exec($sql);
                $nb++;
            } catch (mysqli_sql_exception $e) {
                if (preg_match('/^\s*(CREATE|DROP)\s+TRIGGER/i', $sql)) {
                    fwrite(STDERR, "⚠ Trigger non créé : " . $e->getMessage() . "\n"
                        . "  (erreur 1419 : exécuter une fois  SET GLOBAL log_bin_trust_function_creators = 1;  puis relancer.)\n"
                        . "  Les tables et les vues sont créées ; l'application fonctionne sans le trigger.\n");
                } else {
                    $debut = trim(strtok($sql, "\n"));
                    fwrite(STDERR, "✗ Erreur dans " . basename($fichier) . " : " . $e->getMessage() . "\n  Instruction : $debut\n");
                    exit(1);
                }
            }
            $instruction = '';
        }
    }
    return $nb;
}

$options = $argv ?? [];
if (in_array('--vues', $options, true)) {
    $n = executer_fichier($db, __DIR__ . '/vues.sql');
    echo "vues.sql          : $n instructions exécutées (données conservées)\n";
} else {
    $n = executer_fichier($db, __DIR__ . '/create_tables.sql');
    echo "create_tables.sql : $n instructions exécutées\n";
    if (!in_array('--vide', $options, true)) {
        $n = executer_fichier($db, __DIR__ . '/insert_data.sql');
        echo "insert_data.sql   : $n instructions exécutées\n";
    }
}

// Contrôle final : la base est-elle complète ?
$base = new App\Database\MySQLiDatabase($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_name'], $config['db_port']);
$p = (new App\Models\SchemaModel($base))->problemes();
foreach ($p['erreurs'] as $m)         fwrite(STDERR, "✗ $m\n");
foreach ($p['avertissements'] as $m)  fwrite(STDERR, "⚠ $m\n");
if ($p['erreurs']) { fwrite(STDERR, "Base INCOMPLÈTE. Détail : php database/verifier.php\n"); exit(1); }
echo "Base MySQL prête (tables et vues vérifiées).\n";
