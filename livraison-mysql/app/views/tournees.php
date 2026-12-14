<?php ob_start(); $title = 'Tournées'; ?>
<h1>Saisie d'une tournée</h1>
<p class="petit">Une tournée a une seule moto et un seul livreur. Un livreur ne peut pas changer de moto au cours d'une même journée. La distance vient du couple dépôt / zone.</p>
<form class="carte" method="post" action="/tournees">
  <label>Moto<select name="moto_id" required><?php foreach ($motos as $m): ?>
    <option value="<?= $m['id'] ?>"><?= h($m['immatriculation']) ?> – <?= h($m['modele']) ?></option><?php endforeach; ?></select></label>
  <label>Livreur<select name="livreur_id" required><?php foreach ($livreurs as $l): ?>
    <option value="<?= $l['id'] ?>"><?= h($l['nom']) ?></option><?php endforeach; ?></select></label>
  <label>Dépôt de départ<select name="depot_id" required><?php foreach ($depots as $dp): ?>
    <option value="<?= $dp['id'] ?>"><?= h($dp['nom']) ?></option><?php endforeach; ?></select></label>
  <label>Zone de livraison<select name="zone_id" required><?php foreach ($zones as $z): ?>
    <option value="<?= $z['id'] ?>"><?= h($z['nom']) ?></option><?php endforeach; ?></select></label>
  <label>Début<input type="datetime-local" name="debut" required></label>
  <label>Fin<input type="datetime-local" name="fin" required></label>
  <label>Recette (Ar)<input type="number" name="recette" min="0" step="100" required></label>
  <label>Carburant (Ar)<input type="number" name="carburant" min="0" step="100" required></label>
  <button>Enregistrer</button>
</form>

<h2>Tournées enregistrées (<?= count($tournees) ?>)</h2>
<table>
<tr><th>Début</th><th>Fin</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th class="n">Km A/R</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th></tr>
<?php foreach ($tournees as $t): ?>
<tr>
  <td><?= h(substr($t['debut'], 0, 16)) ?></td><td><?= h(substr($t['fin'], 11, 5)) ?></td>
  <td><?= h($t['immatriculation']) ?></td><td><?= h($t['livreur']) ?></td>
  <td><?= h($t['depot']) ?> → <?= h($t['zone']) ?></td>
  <td class="n"><?= nb($t['km_effectues']) ?></td><td class="n"><?= ar($t['recette']) ?></td>
  <td class="n"><?= ar($t['carburant']) ?></td><td class="n"><?= ar($t['benefice']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
