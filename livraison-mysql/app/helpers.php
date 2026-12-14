<?php
/** Petites fonctions utilitaires utilisées dans les vues et contrôleurs. */

function h(mixed $v): string            // échappe le HTML (protection XSS)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function ar(mixed $n): string           // 107400 -> "107 400 Ar"
{
    return number_format((float) $n, 0, ',', ' ') . ' Ar';
}

function nb(mixed $n, int $dec = 0): string   // nombre avec séparateur d'espaces
{
    return number_format((float) $n, $dec, ',', ' ');
}

function flash(string $type, string $message): void   // message affiché une seule fois
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** Conseil adapté au message d'une exception (base absente, vue manquante, identifiants...). */
function conseil_erreur(Throwable $e): string
{
    $m = $e->getMessage();
    if (preg_match("/doesn't exist|42S02|1146|1356|View .* references invalid/i", $m)) {
        return "Une table ou une vue est absente (ou invalide) dans la base. Lancer « php database/init.php --vues » (les données sont conservées), "
             . "ou « php database/init.php » si des tables manquent (⚠ efface les données). Détail : « php database/verifier.php ».";
    }
    if (preg_match('/1049|Unknown database/i', $m))               return "La base livraison_moto n'existe pas : lancer « php database/init.php ».";
    if (preg_match('/1045|Access denied/i', $m))                   return "Identifiants MySQL refusés : renseigner DB_USER / DB_PASS (voir app/config/config.php).";
    if (preg_match('/2002|2006|Connection refused|No such file/i', $m)) return "MySQL ne répond pas : le démarrer (XAMPP/WAMP/Laragon) et vérifier DB_HOST / DB_PORT.";
    if (preg_match('/mysqli|undefined function.*mysqli|class \"?mysqli/i', $m)) return "Activer l'extension mysqli de PHP (php8.3-mysql sous Ubuntu).";
    return "Lancer « php database/verifier.php » pour tester la base et les 7 rapports.";
}

/** Affiche une page 500 lisible (et vide les tampons de sortie d'une vue à moitié générée). */
function afficher_erreur(Throwable $e, bool $debug): void
{
    while (ob_get_level() > 0) ob_end_clean();
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Erreur 500</title>'
       . '<style>body{font-family:system-ui,sans-serif;max-width:850px;margin:2rem auto;padding:0 1rem}'
       . '.err{background:#fde4e4;color:#900;padding:1rem;border-radius:6px}code,pre{background:#f4f5fb;padding:.2rem .4rem;border-radius:4px;white-space:pre-wrap}</style></head><body>'
       . '<h1>Erreur 500 – la page n\'a pas pu être générée</h1>'
       . '<p class="err"><b>Piste :</b> ' . h(conseil_erreur($e)) . '</p>';
    if ($debug) {
        echo '<h2>Détail technique</h2><pre>' . h(get_class($e) . ' : ' . $e->getMessage()) . "\n"
           . h(basename($e->getFile()) . ':' . $e->getLine()) . '</pre>';
    }
    echo '<p><a href="/">Retour à l\'accueil</a></p></body></html>';
}
