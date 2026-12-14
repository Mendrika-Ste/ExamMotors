<?php ob_start(); $title = 'Connexion'; ?>
<h1>Connexion</h1>
<?php if (!empty($error)): ?><p class="err"><?= h($error) ?></p><?php endif; ?>
<form method="post" action="/login" style="max-width:320px">
  <p><label>Utilisateur<br><input name="login" required autofocus></label></p>
  <p><label>Mot de passe<br><input type="password" name="password" required></label></p>
  <button>Se connecter</button>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
