<?php
// Connexion MySQL. Valeurs par défaut = installation XAMPP/WAMP (root, sans mot de passe).
// Pour changer sans modifier le fichier : variables d'environnement DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
function env_ou(string $nom, string $defaut): string
{
    $v = getenv($nom);
    return $v === false ? $defaut : $v;
}

$hote = env_ou('DB_HOST', '127.0.0.1');
$port = env_ou('DB_PORT', '3306');
$base = env_ou('DB_NAME', 'livraison_moto');   // doit correspondre au nom dans create_tables.sql

return [
    'db_serveur_dsn' => "mysql:host=$hote;port=$port;charset=utf8mb4",              // sans base (pour init.php)
    'db_dsn'         => "mysql:host=$hote;port=$port;dbname=$base;charset=utf8mb4",
    'db_user'        => env_ou('DB_USER', 'root'),
    'db_pass'        => env_ou('DB_PASS', ''),
    'views_path'     => __DIR__ . '/../views',
    'debug'          => env_ou('APP_DEBUG', '1') !== '0',   // 1 = affiche le détail des erreurs 500 (APP_DEBUG=0 pour le masquer)
    'jours_par_mois' => 25,   // une moto doit travailler 25 jours par mois (énoncé)
];
