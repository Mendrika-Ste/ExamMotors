<?php ob_start(); $title = 'Bénéfice par jour'; ?>
<h1>3. Bénéfice total par jour</h1>
<table>
<tr><th>Jour</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><td><?= h($l['jour']) ?></td><td class="n"><?= ar($l['recette']) ?></td><td class="n"><?= ar($l['carburant']) ?></td><td class="n"><b><?= ar($l['benefice']) ?></b></td></tr>
<?php endforeach; ?>
<tfoot><tr><td>Total</td><td class="n"><?= ar(array_sum(array_column($lignes, 'recette'))) ?></td><td class="n"><?= ar(array_sum(array_column($lignes, 'carburant'))) ?></td><td class="n"><?= ar(array_sum(array_column($lignes, 'benefice'))) ?></td></tr></tfoot>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
