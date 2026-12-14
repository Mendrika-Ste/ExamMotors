<?php
// Crée la base MySQL : create_tables.sql (tables, trigger, vues) puis data_test.sql (données de test).
// Usage :  php database/init.php            (schéma + données de test)
//          php database/init.php --vide     (schéma seul)
$config = require __DIR__ . '/../app/config/config.php';

try {
    $pdo = new PDO($config['db_serveur_dsn'], $config['db_user'], $config['db_pass']);
} catch (PDOException $e) {
    fwrite(STDERR, "Connexion MySQL impossible : " . $e->getMessage() . "\n"
        . "Vérifier que MySQL est démarré et les variables DB_USER / DB_PASS.\n");
    exit(1);
}
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/** Exécute un fichier .sql instruction par instruction (gère les lignes « DELIMITER $$ » des triggers). */
function executer_fichier(PDO $pdo, string $fichier): int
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
            $pdo->exec($sql);
            $nb++;
            $instruction = '';
        }
    }
    return $nb;
}

$n = executer_fichier($pdo, __DIR__ . '/create_tables.sql');
echo "create_tables.sql : $n instructions exécutées\n";
if (!in_array('--vide', $argv ?? [], true)) {
    $n = executer_fichier($pdo, __DIR__ . '/data_test.sql');
    echo "data_test.sql     : $n instructions exécutées\n";
}
echo "Base MySQL prête.\n";
