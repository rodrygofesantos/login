<?php
require_once __DIR__ . '/../app/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$nome=trim($_POST['nome']??''); $telefone=trim($_POST['telefone']??''); $usuario=trim($_POST['usuario']??''); $senha=trim($_POST['senha']??''); $confirmar=trim($_POST['confirmar']??'');
if ($nome===''||$telefone===''||$usuario===''||$senha===''||$confirmar===''){ header('Location: register.php?err=Preencha todos os campos.'); exit; }
if ($senha!==$confirmar){ header('Location: register.php?err=As senhas não conferem.'); exit; }
try{
  $hash=password_hash($senha,PASSWORD_BCRYPT);
  $stmt=$pdo->prepare('INSERT INTO usuarios (nome, telefone, usuario, senha_hash) VALUES (:nome,:telefone,:usuario,:hash)');
  $stmt->bindValue(':nome',$nome); $stmt->bindValue(':telefone',$telefone); $stmt->bindValue(':usuario',$usuario); $stmt->bindValue(':hash',$hash);
  $stmt->execute(); header('Location: index.php?ok=Cadastro realizado! Faça login.');
}catch(PDOException $e){
  if (($e->errorInfo[1]??0)==1062){ header('Location: register.php?err=Usuário já existe.'); }
  else { header('Location: register.php?err=Erro ao salvar.'); }
}