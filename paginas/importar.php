<?php

session_start();

include("../conexao.php");

if (!isset($_FILES['arquivoCSV']) || $_FILES['arquivoCSV']['error'] !== UPLOAD_ERR_OK) {

    $_SESSION['mensagemErroImportar'] = "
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
                           Erro ao fazer upload do arquivo!

                                        <button
                                    type='button'
                                    class='btn-close'
                                    data-bs-dismiss='alert'
                                    aria-label='Fechar'
                                    style='position:absolute; top:50%; right:10px; transform:translateY(-50%);'>
                                </button>
                        </div>";



    header("Location: dashboard.php");
    exit;
}

$arquivo = fopen($_FILES['arquivoCSV']['tmp_name'], 'r');

if (!$arquivo) {

    $_SESSION['mensagemErroImportarNaoEncontrado'] = "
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
                            Arquivo não encontrado!

                                        <button
                                    type='button'
                                    class='btn-close'
                                    data-bs-dismiss='alert'
                                    aria-label='Fechar'
                                    style='position:absolute; top:50%; right:10px; transform:translateY(-50%);'>
                                </button>
                        </div>";



    header("Location: dashboard.php");
    exit;
}

while (($linha = fgetcsv($arquivo, 1000, ",")) !== false) {

    // ignora linhas vazias
    if (count($linha) < 4) continue;

    $matricula = mysqli_real_escape_string($conection, trim($linha[0]));
    $nome      = mysqli_real_escape_string($conection, trim($linha[1]));
    $idSerie   = (int) trim($linha[2]);
    $idCurso   = (int) trim($linha[3]);

    mysqli_query(
        $conection,
        "INSERT INTO alunos (matricula, nome, id_serie, id_curso)
         VALUES ('$matricula', '$nome', $idSerie, $idCurso)"
    );
}

fclose($arquivo);


$_SESSION['mensagemSucessoImportacao'] = "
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
                                                Importação feita com sucesso!

                                                <button
                                    type='button'
                                    class='btn-close'
                                    data-bs-dismiss='alert'
                                    aria-label='Fechar'
                                    style='position:absolute; top:50%; right:10px; transform:translateY(-50%);'>
                                </button>
                            </div>";


header("Location: ../dashboard.php");
exit;