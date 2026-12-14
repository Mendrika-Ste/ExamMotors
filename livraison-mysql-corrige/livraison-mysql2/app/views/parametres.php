<?php ob_start(); $title = 'Paramètres de salaire'; $aujourdhui = date('Y-m-d'); ?>
<h1>Paramètres de salaire</h1>
<p class="petit">Chaque modification est <b>ajoutée avec une date d'effet</b> : les jours antérieurs gardent les anciennes valeurs, donc les salaires déjà calculés ne changent pas.</p>

<h2>Taux de salaire</h2>
<form class="carte" method="post" action="/parametres/taux">
  <label>Taux si versement ≥ minimum (%)<input name="taux_haut" value="25" required></label>
  <label>Taux si versement &lt; minimum (%)<input name="taux_bas" value="8" required></label>
  <label>S'applique à partir du<input type="date" name="date_effet" value="<?= $aujourdhui ?>" required></label>
  <button>Enregistrer</button>
</form>
<table>
<tr><th>Date d'effet</th><th class="n">Taux haut</th><th class="n">Taux bas</th></tr>
<?php foreach ($taux as $t): ?>
<tr><td><?= h($t['date_effet']) ?></td><td class="n"><?= nb($t['taux_haut'], 2) ?> %</td><td class="n"><?= nb($t['taux_bas'], 2) ?> %</td></tr>
<?php endforeach; ?>
</table>

<h2>Versement minimum par moto</h2>
<form class="carte" method="post" action="/parametres/versement">
  <label>Moto<select name="moto_id" required><?php foreach ($motos as $m): ?>
    <option value="<?= $m['id'] ?>"><?= h($m['immatriculation']) ?></option><?php endforeach; ?></select></label>
  <label>Montant minimum (Ar)<input type="number" name="montant" min="0" step="1000" required></label>
  <label>S'applique à partir du<input type="date" name="date_effet" value="<?= $aujourdhui ?>" required></label>
  <button>Enregistrer</button>
</form>
<table>
<tr><th>Moto</th><th>Date d'effet</th><th class="n">Versement minimum</th></tr>
<?php foreach ($versements as $v): ?>
<tr><td><?= h($v['immatriculation']) ?></td><td><?= h($v['date_effet']) ?></td><td class="n"><?= ar($v['montant']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
