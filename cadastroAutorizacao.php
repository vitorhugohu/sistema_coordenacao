<?php

session_start();

include("conexao.php");

$alunoId = $_POST["aluno"];
$tipoAutorizacao = $_POST["tipoAutorizacao"];
$hora = $_POST["hora"];
$descricao = $_POST["descricao"];
$dataVigencia = $_POST["data_vigencia"];
// Se o usuário escolheu "Outros", usa o texto digitado
if ($tipoAutorizacao == "Outros") {
    $tipoAutorizacao = $_POST["outros"];
}

$dataVigenciaTimestamp = strtotime($dataVigencia);

// se inválido OU menor que agora
if (!$dataVigenciaTimestamp || $dataVigenciaTimestamp < time()) {
    $dataVigenciaTimestamp = time();
}

$dataVigenciaFinal = date("Y-m-d", $dataVigenciaTimestamp);

$sql = "INSERT INTO autorizacao (
    id_aluno,
    status_id,
    data_emissao,
    data_vigencia,
    hora,
    descricao
) VALUES (
    '$alunoId',
    '$tipoAutorizacao',
    NOW(),
    '$dataVigenciaFinal',
    '$hora',
    '$descricao'
)";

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