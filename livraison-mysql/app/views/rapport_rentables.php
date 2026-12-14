<?php ob_start(); $title = 'Tournées les plus rentables'; ?>
<h1>4. Tournées les plus rentables par jour</h1>
<form method="get" action="/rapports/rentables" class="carte" style="max-width:360px">
  <label>Combien de tournées par jour ?<input type="number" name="top" min="1" max="10" value="<?= (int) $top ?>"></label>
  <button>Afficher</button>
</form>
<table>
<tr><th>Jour</th><th>Rang</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th>Début</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><td><?= h($l['jour']) ?></td><td><?= $l['rang'] ?></td><td><?= h($l['immatriculation']) ?></td><td><?= h($l['livreur']) ?></td>
<td><?= h($l['depot']) ?> → <?= h($l['zone']) ?></td><td><?= h(substr($l['debut'], 11, 5)) ?></td>
<td class="n"><?= ar($l['recette']) ?></td><td class="n"><?= ar($l['carburant']) ?></td><td class="n"><b><?= ar($l['benefice']) ?></b></td></tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
