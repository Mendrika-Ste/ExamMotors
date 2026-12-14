<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title ?? 'Coopérative de livraison') ?></title>
<style>
body{font-family:system-ui,sans-serif;max-width:1050px;margin:1.5rem auto;padding:0 1rem;color:#222}
nav{display:flex;flex-wrap:wrap;gap:.4rem 1rem;padding:.6rem 0;border-bottom:2px solid #222E76;margin-bottom:1rem}
nav a{text-decoration:none;font-weight:600}
table{width:100%;border-collapse:collapse;margin:.8rem 0}th,td{padding:.4rem .5rem;border-bottom:1px solid #ddd;text-align:left}
th{background:#222E76;color:#fff}td.n,th.n{text-align:right;font-variant-numeric:tabular-nums}
a{color:#222E76}tfoot td{font-weight:700;border-top:2px solid #222}
form.carte{background:#f4f5fb;padding:1rem;border-radius:6px;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:.7rem;align-items:end}
label{display:block;font-size:.85rem;font-weight:600}input,select{width:100%;padding:.35rem;box-sizing:border-box}
button{padding:.5rem 1rem;background:#222E76;color:#fff;border:0;border-radius:4px;cursor:pointer}
.ok{background:#e4f6e4;padding:.6rem;border-radius:4px}.err{background:#fde4e4;color:#900;padding:.6rem;border-radius:4px}
.pos{color:#0a6b0a}.neg{color:#b00}.petit{color:#666;font-size:.85rem}
.menu{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:.8rem}
.menu a{display:block;padding:1rem;background:#f4f5fb;border-radius:6px}
</style>
</head>
<body>
<?php if (!empty($_SESSION['user'])): ?>
<nav>
  <a href="/">Accueil</a>
  <a href="/tournees">Tournées</a><a href="/pannes">Pannes</a><a href="/parametres">Paramètres</a>
  <span>|</span>
  <a href="/rapports/journalier">Journalier</a>
  <a href="/rapports/benefice-moto">Bénéfice/moto</a>
  <a href="/rapports/benefice-jour">Bénéfice/jour</a>
  <a href="/rapports/rentables">Rentables</a>
  <a href="/rapports/disponibles">Disponibles</a>
  <a href="/rapports/pannes">Taux de pannes</a>
  <a href="/rapports/salaires">Salaires</a>
  <span style="margin-left:auto">Connecté : <?= h($_SESSION['user']) ?> — <a href="/logout">Déconnexion</a></span>
</nav>
<?php endif; ?>
<?php foreach ($_SESSION['flash'] ?? [] as $f): ?>
<p class="<?= h($f['type']) ?>"><?= h($f['message']) ?></p>
<?php endforeach; unset($_SESSION['flash']); ?>
<?= $content ?></body>
</html>
