<?php
session_start();
$ok = $_GET['ok'] ?? ''; $err = $_GET['err'] ?? '';
if (isset($_SESSION['user'])) { header('Location: listar_usuarios.php'); exit; }
?><!doctype html><html lang="pt-br"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistema de Login</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="container"><div class="card">
<header><img src="../assets/logo.png" alt="logo"/><div class="brand">unipac.br</div></header>
<h1>Sistema de Login</h1>
<?php if ($ok): ?><div class="success alert"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<form class="form" method="post" action="login.php" autocomplete="off">
  <input class="input" type="text" name="usuario" placeholder="Usuário" required minlength="3" maxlength="80">
  <input class="input" type="password" name="senha" placeholder="Senha" required minlength="4" maxlength="64">
  <button class="button" type="submit">ACESSAR</button>
</form>
<div class="helper">Ainda não é inscrito? <a href="register.php">Inscreva-se!</a></div>
</div></div></body></html>
