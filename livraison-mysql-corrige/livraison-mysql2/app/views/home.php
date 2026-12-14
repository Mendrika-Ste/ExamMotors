<?php ob_start(); $title = 'Accueil'; ?>
<h1>Coopérative de livraison à moto – Antananarivo</h1>
<?php $problemes = $problemes ?? ['erreurs' => [], 'avertissements' => [], 'reparation' => '']; ?>
<?php if ($problemes['erreurs']): ?>
<div class="err">
  <b>La base de données est incomplète : certains rapports donneront une erreur 500.</b>
  <ul><?php foreach ($problemes['erreurs'] as $m): ?><li><?= h($m) ?></li><?php endforeach; ?></ul>
  <?php if ($problemes['reparation']): ?>À lancer dans le dossier du projet : <code><?= h($problemes['reparation']) ?></code><?php endif; ?>
</div>
<?php endif; ?>
<?php foreach ($problemes['avertissements'] as $m): ?><p class="petit">⚠ <?= h($m) ?></p><?php endforeach; ?>
<h2>Saisie</h2>
<div class="menu">
  <a href="/tournees"><b>Tournées</b><br>Saisir date/heure de début et de fin, recette, carburant</a>
  <a href="/pannes"><b>Pannes</b><br>Noter les périodes où une moto est en panne</a>
  <a href="/parametres"><b>Paramètres de salaire</b><br>Versement minimum par moto, taux 25 % / 8 %</a>
</div>
<h2>Rapports</h2>
<div class="menu">
  <a href="/rapports/journalier"><b>1. Liste par jour</b><br>Moto, livreur, km, recette, carburant</a>
  <a href="/rapports/benefice-moto"><b>2. Bénéfice par moto</b></a>
  <a href="/rapports/benefice-jour"><b>3. Bénéfice par jour</b></a>
  <a href="/rapports/rentables"><b>4. Tournées les plus rentables</b></a>
  <a href="/rapports/disponibles"><b>5. Motos disponibles</b><br>à une date donnée</a>
  <a href="/rapports/pannes"><b>6. Taux de pannes</b><br>par mois et par moto</a>
  <a href="/rapports/salaires"><b>7. Salaire journalier</b><br>de chaque livreur</a>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
