<?php
session_start();


if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
   <link rel="stylesheet" href="style.css">
  
</head>
<body>


<div class="dashboard-container">
  <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['usuario']) ?>!</h1>


  <?php if (isset($_COOKIE['usuario'])): ?>
    <p><em>Você optou por lembrar seu login: <strong><?= htmlspecialchars($_COOKIE['usuario']) ?></strong></em></p>
  <?php endif; ?>


  <a class="logout-button" href="sair.php">Sair</a>
</div>


</body>
</html>
