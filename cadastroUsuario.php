<?php

session_start();

include("conexao.php");

$nome = $_POST["nome"];
$usuario = $_POST["nomeUsuario"];
$senhaUsuario = $_POST["senhaUsuario"];
$emailUsuario = $_POST["emailUsuario"];
$ipUsuario = $_POST["ipUsuario"];
$permissaoAdmin = $_POST["permissaoAdmin"] ? 1 : 0;

$senha_criptografada = password_hash($senhaUsuario, PASSWORD_DEFAULT);

$cadastro = mysqli_query($conection, "INSERT INTO usuarios(nome, nome_usuario, senha, email, ip, permissao_administrador) VALUES ('$nome', '$usuario' ,'$senha_criptografada', '$emailUsuario', '$ipUsuario', '$permissaoAdmin')");

if ($cadastro) {

    $_SESSION['mensagem'] = "
                            <div class='alert alert-success alert-dismissible fade show mt-3 mx-auto'
                                role='alert'
                                style='
                                    max-width:400px;
                                    padding:10px 40px 10px 12px;
                                    font-size:14px;
                                    text-align:center;
                                    position:relative;
                                '>

                                                <i class='bi bi-check-circle-fill'></i>
                                                Dados cadastrados com sucesso!

                                                <button
                                    type='button'
                                    class='btn-close'
                                    data-bs-dismiss='alert'
                                    aria-label='Fechar'
                                    style='position:absolute; top:50%; right:10px; transform:translateY(-50%);'>
                                </button>
                            </div>";

    header('Location: dashboard.php');
    exit;
} else {

    $_SESSION['mensagem'] = "
                        <div class='alert alert-danger alert-dismissible fade show mt-3 mx-auto'
                            role='alert'
                            style='
                                    max-width:400px;
                                    padding:10px 40px 10px 12px;
                                    font-size:14px;
                                    text-align:center;
                                    position:relative;
                                '>

                            <i class='bi bi-exclamation-triangle-fill'></i>
                            Erro ao cadastrar os dados!

                                        <button
                                    type='button'
                                    class='btn-close'
                                    data-bs-dismiss='alert'
                                    aria-label='Fechar'
                                    style='position:absolute; top:50%; right:10px; transform:translateY(-50%);'>
                                </button>
                        </div>";

    header('Location: dashboard.php');
    exit;
}
