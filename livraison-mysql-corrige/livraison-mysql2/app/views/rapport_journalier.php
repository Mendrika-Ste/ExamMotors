<?php ob_start(); $title = 'Liste par jour'; ?>
<h1>1. Motos et livreurs par jour</h1>
<table>
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th class="n">Tournées</th><th class="n">Km effectués</th><th class="n">Recette</th><th class="n">Carburant</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><td><?= h($l['jour']) ?></td><td><?= h($l['immatriculation']) ?></td><td><?= h($l['livreur']) ?></td>
<td class="n"><?= $l['nb_tournees'] ?></td><td class="n"><?= nb($l['km_effectues']) ?> km</td>
<td class="n"><?= ar($l['recette']) ?></td><td class="n"><?= ar($l['carburant']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
