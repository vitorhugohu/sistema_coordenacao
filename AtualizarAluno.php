<?php

session_start();

include("conexao.php");

$id = $_POST["idAluno"];
$matricula = $_POST["editarMatricula"];
$nome = $_POST["editarNome"];
$serie = $_POST["serieEditar"];
$curso = $_POST["cursoEditar"];

$sql = "UPDATE alunos SET matricula = '$matricula', nome = '$nome', id_serie = '$serie', id_curso = '$curso' WHERE id = '$id'";

$dados = mysqli_query($conection, $sql);

// RESULTADO
if ($dados) {

    $_SESSION['mensagemAtualizar'] = "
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
                                                Dados atualizados com sucesso!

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

    $_SESSION['mensagemAtualizar'] = "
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
                            Erro ao atualizar os dados!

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