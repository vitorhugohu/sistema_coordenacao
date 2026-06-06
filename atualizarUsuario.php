<?php

session_start();

include("conexao.php");

// RECEBENDO DADOS
$id = $_POST["idUsuario"];
$nome = $_POST["nome"];
$usuario = $_POST["nomeUsuario"];
$senha = $_POST["senhaUsuario"];
$email = $_POST["emailUsuario"];
$ip = $_POST["ipUsuario"];

// CHECKBOX
$permissaoAdmin = isset($_POST["permissaoAdmin"]) ? 1 : 0;


// SQL BASE
$sql = "UPDATE usuarios 
        SET nome = '$nome',
            nome_usuario = '$usuario',
            email = '$email',
            ip = '$ip',
            permissao_administrador = '$permissaoAdmin'";


// SE DIGITAR NOVA SENHA
if (!empty($senha)) {

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $sql .= ", senha = '$senhaHash'";
}


// WHERE
$sql .= " WHERE id = '$id'";


// EXECUTA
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
