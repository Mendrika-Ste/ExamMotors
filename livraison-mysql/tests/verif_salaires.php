<?php
// Vérifie que modifier les taux (25 %/8 %) ou le versement minimum ne change PAS les salaires des jours passés.
// Usage : php tests/verif_salaires.php
// Les modifications sont faites dans une TRANSACTION puis annulées (ROLLBACK) : la base n'est pas altérée.
$config = require __DIR__ . '/../app/config/config.php';
$pdo = new PDO($config['db_dsn'], $config['db_user'], $config['db_pass']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$lire = fn() => $pdo->query('SELECT jour, livreur, immatriculation, versement, versement_min, taux_applique, salaire
                             FROM v_salaire_journalier ORDER BY jour, livreur')->fetchAll();

$avant = $lire();
$dateEffet = '2026-11-05';

$pdo->beginTransaction();
$pdo->exec("INSERT INTO taux_salaire (taux_haut, taux_bas, date_effet) VALUES (30, 10, '$dateEffet')");
$pdo->exec("INSERT INTO versement_minimum (moto_id, montant, date_effet) VALUES (1, 90000, '$dateEffet')");
$apres = $lire();
$pdo->rollBack();

$anciensIdentiques = true; $anciens = 0; $nouveauxChanges = 0;
foreach ($avant as $i => $a) {
    $b = $apres[$i];
    if ($a['jour'] < $dateEffet) {
        $anciens++;
        if ($a != $b) { $anciensIdentiques = false; echo "DIFFÉRENCE sur un jour ancien : {$a['jour']} {$a['livreur']}\n"; }
    } elseif ($a['salaire'] != $b['salaire']) {
        $nouveauxChanges++;
    }
}
printf("Jours antérieurs au %s : %d lignes, %s\n", $dateEffet, $anciens, $anciensIdentiques ? 'TOUTES inchangées ✔' : 'ERREUR ✘');
printf("Lignes à partir du %s dont le salaire a changé : %d (normal : nouveaux taux)\n", $dateEffet, $nouveauxChanges);
exit($anciensIdentiques ? 0 : 1);
