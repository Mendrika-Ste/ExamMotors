<?php
// Diagnostic : la base est-elle complète et les 7 rapports s'exécutent-ils ?
// Usage : php database/verifier.php        (aucune donnée n'est modifiée)
$config = require __DIR__ . '/../app/config/config.php';
spl_autoload_register(function (string $classe) {
    $f = __DIR__ . '/../app/' . str_replace('\\', '/', substr($classe, 4)) . '.php';
    if (str_starts_with($classe, 'App\\') && is_file($f)) require $f;
});

try {
    $pdo = new PDO($config['db_dsn'], $config['db_user'], $config['db_pass']);
} catch (PDOException $e) {
    echo "✗ Connexion impossible : " . $e->getMessage() . "\n";
    echo "  Vérifier : MySQL démarré, base livraison_moto créée (php database/init.php), DB_USER / DB_PASS, extension pdo_mysql.\n";
    exit(1);
}
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
echo "✓ Connexion à « " . $pdo->query('SELECT DATABASE()')->fetchColumn() . " » (" . $pdo->query('SELECT VERSION()')->fetchColumn() . ")\n";

$p = (new App\Models\SchemaModel($pdo))->problemes();
foreach ($p['erreurs'] as $m)        echo "✗ $m\n";
foreach ($p['avertissements'] as $m) echo "⚠ $m\n";
if (!$p['erreurs']) echo "✓ Tables et vues présentes et lisibles\n";

echo "\nLignes par table :\n";
foreach (App\Models\SchemaModel::TABLES as $t) {
    try { printf("  %-18s %d\n", $t, $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn()); }
    catch (Throwable $e) { printf("  %-18s ✗ absente\n", $t); }
}

echo "\nLes 7 rapports :\n";
$r = new App\Models\RapportModel($pdo);
$jour = (new App\Models\ReferenceModel($pdo))->dernierJour();
$tests = [
    '1. journalier'      => fn() => $r->journalier(),
    '2. bénéfice/moto'   => fn() => $r->beneficeParMoto(),
    '3. bénéfice/jour'   => fn() => $r->beneficeParJour(),
    '4. rentables'       => fn() => $r->tourneesRentables(1),
    "5. disponibles ($jour)" => fn() => $r->motosDisponibles($jour),
    '6. taux de pannes'  => fn() => $r->tauxPannes($config['jours_par_mois']),
    '7. salaires'        => fn() => $r->salaires(),
];
$ko = count($p['erreurs']);
foreach ($tests as $nom => $f) {
    try { printf("  ✓ %-28s %d ligne(s)\n", $nom, count($f())); }
    catch (Throwable $e) { $ko++; printf("  ✗ %-28s %s\n", $nom, $e->getMessage()); }
}
if ($ko && $p['reparation']) echo "\n→ Réparation conseillée : {$p['reparation']}\n";
exit($ko ? 1 : 0);
