<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
  
</head>
<body>


<div class="login-container">
  <h2>Login</h2>


  <?php if (isset($_SESSION['erro'])): ?>
    <div class="msg"><?= $_SESSION['erro']; unset($_SESSION['erro']); ?></div>
  <?php endif; ?>


  <form action="validar.php" method="post">
    <label>Usuário:</label>
    <input type="text" name="usuario" value="<?= $_COOKIE['usuario'] ?? '' ?>" required>


    <label>Senha:</label>
    <input type="password" name="senha" required>


    <div class="checkbox">
      <label><input type="checkbox" name="lembrar" <?= isset($_COOKIE['usuario']) ? 'checked' : '' ?>> Lembrar-me</label>
    </div>


    <input type="submit" value="Entrar">
  </form>
</div>


</body>
</html>
