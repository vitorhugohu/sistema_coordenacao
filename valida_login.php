<?php
session_start();
include("conexao.php");

$usuario = $_POST["nome_usuario"];
$senha = $_POST["senha"];

$dados = mysqli_query($conection, "SELECT * FROM usuarios WHERE nome_usuario = '$usuario'");
$resultado_usuarios = mysqli_fetch_assoc($dados);

$ip = $_SERVER['REMOTE_ADDR'];

if ($ip !== $resultado_usuarios["ip"]) {
	header('Location: index.php?erroIp=1');
	exit;
}

$id = $resultado_usuarios["id"];
$usuarioBanco = $resultado_usuarios["nome_usuario"];
$senhaBanco = $resultado_usuarios["senha"];
$nome = $resultado_usuarios["nome"];

if (($usuario == $usuarioBanco) && (password_verify($senha, $senhaBanco))) {
	$_SESSION["nome"] = $nome;
	$_SESSION["nome_usuario"] = $usuarioBanco;
	$_SESSION["id"] = $id;
	header('Location: dashboard.php');
	exit;
} else {
	header('Location: index.php?erro=1');
	exit;
}
