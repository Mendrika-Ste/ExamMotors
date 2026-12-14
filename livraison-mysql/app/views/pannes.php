<?php ob_start(); $title = 'Pannes'; ?>
<h1>Pannes des motos</h1>
<form class="carte" method="post" action="/pannes">
  <label>Moto<select name="moto_id" required><?php foreach ($motos as $m): ?>
    <option value="<?= $m['id'] ?>"><?= h($m['immatriculation']) ?></option><?php endforeach; ?></select></label>
  <label>Premier jour de panne<input type="date" name="date_debut" required></label>
  <label>Dernier jour (vide = en cours)<input type="date" name="date_fin"></label>
  <button>Enregistrer</button>
</form>
<table>
<tr><th>Moto</th><th>Du</th><th>Au</th></tr>
<?php foreach ($pannes as $p): ?>
<tr><td><?= h($p['immatriculation']) ?></td><td><?= h($p['date_debut']) ?></td><td><?= $p['date_fin'] ? h($p['date_fin']) : '<em>en cours</em>' ?></td></tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
