<?php ob_start(); $title = 'Salaires journaliers'; ?>
<h1>7. Salaire journalier de chaque livreur</h1>
<p class="petit">Versement = total des recettes de la moto ce jour-là. Taux et minimum = ceux en vigueur le jour concerné.</p>
<table>
<tr><th>Jour</th><th>Livreur</th><th>Moto</th><th class="n">Versement</th><th class="n">Minimum</th><th class="n">Taux</th><th class="n">Salaire</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><td><?= h($l['jour']) ?></td><td><?= h($l['livreur']) ?></td><td><?= h($l['immatriculation']) ?></td>
<td class="n"><?= ar($l['versement']) ?></td><td class="n"><?= $l['versement_min'] === null ? '—' : ar($l['versement_min']) ?></td>
<td class="n"><?= nb($l['taux_applique'], 2) ?> %</td><td class="n"><b><?= ar($l['salaire']) ?></b></td></tr>
<?php endforeach; ?>
<tfoot><tr><td colspan="6">Total</td><td class="n"><?= ar(array_sum(array_column($lignes, 'salaire'))) ?></td></tr></tfoot>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
