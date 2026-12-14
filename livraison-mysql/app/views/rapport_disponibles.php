<?php ob_start(); $title = 'Motos disponibles'; ?>
<h1>5. Motos disponibles à une date</h1>
<form method="get" action="/rapports/disponibles" class="carte" style="max-width:360px">
  <label>Date<input type="date" name="date" value="<?= h($date) ?>" required></label>
  <button>Afficher</button>
</form>
<p>Motos <b>non en panne</b> le <b><?= h($date) ?></b> : <?= count($lignes) ?></p>
<table>
<tr><th>Moto</th><th>Modèle</th><th>Conduite ce jour-là par</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><td><?= h($l['immatriculation']) ?></td><td><?= h($l['modele']) ?></td><td><?= $l['livreur_du_jour'] ? h($l['livreur_du_jour']) : '<em>pas encore affectée</em>' ?></td></tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
