<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

$config = require __DIR__ . '/../app/config/config.php';

session_start();

// Connexion MySQL partagée via l'extension native MySQLi (sans PDO).
Flight::register('db', App\Database\MySQLiDatabase::class, [
    $config['db_host'], $config['db_user'], $config['db_pass'], $config['db_name'], $config['db_port']
]);
Flight::set('flight.views.path', $config['views_path']);
Flight::set('jours_par_mois', $config['jours_par_mois']);

// Toute exception (SQL, vue manquante...) donne une page d'erreur explicite au lieu d'un 500 muet
Flight::map('error', function (Throwable $e) use ($config) {
    error_log(get_class($e) . ' : ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    afficher_erreur($e, $config['debug']);
});

require __DIR__ . '/../app/config/routes.php';

Flight::start();
