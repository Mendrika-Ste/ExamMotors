<?php ob_start(); $title = 'Taux de pannes'; ?>
<h1>6. Taux de pannes par mois</h1>
<p class="petit">Taux = jours de panne du mois ÷ <?= (int) $jours ?> jours de travail × 100 (plafonné à 100 %).</p>
<table>
<tr><th>Mois</th><th>Moto</th><th class="n">Jours de panne</th><th class="n">Taux de pannes</th></tr>
<?php foreach ($lignes as $l): ?>
<tr><td><?= h($l['mois']) ?></td><td><?= h($l['moto']) ?></td><td class="n"><?= $l['jours_panne'] ?></td>
<td class="n <?= $l['taux_panne_pct'] > 0 ? 'neg' : '' ?>"><?= nb($l['taux_panne_pct'], 2) ?> %</td></tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
