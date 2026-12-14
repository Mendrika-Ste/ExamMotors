<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

$config = require __DIR__ . '/../app/config/config.php';

session_start();

// Connexion MySQL partagée : Flight::db() renvoie le même objet PDO dans toute l'application
Flight::register('db', PDO::class, [$config['db_dsn'], $config['db_user'], $config['db_pass']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);   // vraies requêtes préparées
});
Flight::set('flight.views.path', $config['views_path']);
Flight::set('jours_par_mois', $config['jours_par_mois']);

// Toute exception (SQL, vue manquante...) donne une page d'erreur explicite au lieu d'un 500 muet
Flight::map('error', function (Throwable $e) use ($config) {
    error_log(get_class($e) . ' : ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    afficher_erreur($e, $config['debug']);
});

require __DIR__ . '/../app/config/routes.php';

Flight::start();
