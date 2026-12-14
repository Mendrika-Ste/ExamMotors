<?php ob_start(); $title = 'Bénéfice par moto'; ?>
<h1>2. Bénéfice total par moto</h1>
<p class="petit">Bénéfice = recette − carburant.</p>
<table>
<tr><th>Moto</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><td><?= h($l['immatriculation']) ?></td><td class="n"><?= ar($l['recette']) ?></td><td class="n"><?= ar($l['carburant']) ?></td><td class="n"><b><?= ar($l['benefice']) ?></b></td></tr>
<?php endforeach; ?>
<tfoot><tr><td>Total</td><td class="n"><?= ar(array_sum(array_column($lignes, 'recette'))) ?></td><td class="n"><?= ar(array_sum(array_column($lignes, 'carburant'))) ?></td><td class="n"><?= ar(array_sum(array_column($lignes, 'benefice'))) ?></td></tr></tfoot>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
