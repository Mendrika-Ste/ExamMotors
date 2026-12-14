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
