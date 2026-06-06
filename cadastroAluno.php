<?php

session_start();

include("conexao.php");

$matricula = $_POST["matricula"];
$nome = $_POST["nome"];
$serie = $_POST["serie"];
$curso = $_POST["curso"];

$sql = "INSERT INTO alunos(matricula, nome, id_serie, id_curso) VALUES ('$matricula', '$nome', '$serie', '$curso')";

$dados = mysqli_query($conection, $sql);

if ($dados) {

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