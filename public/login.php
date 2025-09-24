<?php
session_start(); require_once __DIR__ . '/../app/config.php';
if ($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location:index.php'); exit; }
$u=trim($_POST['usuario']??''); $s=trim($_POST['senha']??'');
if ($u===''||$s===''){ header('Location:index.php?err=Informe usuário e senha.'); exit; }
$stmt=$pdo->prepare('SELECT id,usuario,senha_hash FROM usuarios WHERE usuario=:u LIMIT 1'); $stmt->bindValue(':u',$u); $stmt->execute(); $row=$stmt->fetch();
if(!$row || !password_verify($s,$row['senha_hash'])){ header('Location:index.php?err=Credenciais inválidas.'); exit; }
$_SESSION['user']=['id'=>$row['id'],'usuario'=>$row['usuario']]; header('Location: listar_usuarios.php');