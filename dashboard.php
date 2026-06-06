<?php
session_start();

include("conexao.php");

if (!isset($_SESSION["nome_usuario"])) {
    header('location: index.php?acessoDireto=1');
    exit;
}

$id = $_SESSION["id"];

$id = $_SESSION["id"];

$dados = mysqli_query($conection, "
    INSERT INTO auditoria (id_usuario, data)
    VALUES ('$id', NOW())
");

?>

<!doctype html>
<html lang="pt-br" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel Coordenação</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">


    <style>
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg, #1f3733, #111827);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        /* CONTEÚDO */
        main>.container {
            padding-top: 90px;
        }

        /* ALERTAS */
        .alert-fixed {
            max-width: 700px;
            margin: 15px auto;
            border-radius: 10px;
            font-size: 14px;
            padding: 12px 18px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        /* CARDS / MODAIS */
        .modal-content {
            border-radius: 14px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            border-bottom: none;
        }

        /* INPUTS */
        .form-control,
        .form-select {
            height: 48px;
            border-radius: 10px;
            border: 1px solid #dee2e6;
            transition: 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, .15);
        }

        /* BOTÕES */
        .btn {
            border-radius: 10px;
            height: 44px;
            font-weight: 500;
        }

        /* FOOTER */
        .footer {
            background: #111827;
            color: #9ca3af;
            font-size: 14px;
        }

        .footer small {
            color: #9ca3af;
        }

        /* DROPDOWN */
        .dropdown-menu {
            border-radius: 10px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .dropdown-item:hover {
            background: #f3f4f6;
        }

        /* LIXEIRA */
        .link-excluir {
            color: #dc3545;
            transition: 0.2s;
        }

        .link-excluir:hover {
            color: #bb2d3b;
            transform: scale(1.15);
        }

        /* LÁPIS */
        .link-editar {
            color: #0d6efd;
            transition: 0.2s;
        }

        .link-editar:hover {
            color: #0a58ca;
            transform: scale(1.15);
        }

        /* IMPRIMIR */
        .link-imprimir {
            color: #198754;
            transition: 0.2s;
        }

        .link-imprimir:hover {
            color: #146c43;
            transform: scale(1.15);
        }

        /* Permite o efeito de zoom */
        .link-excluir,
        .link-editar,
        .link-imprimir {
            display: inline-block;
        }

        .pagination .page-link {
            border-radius: 8px;
            margin: 0 2px;
        }

        .pagination .page-item.active .page-link {
            background: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-close:focus {
            box-shadow: none !important;
        }

        /* Select2 Bootstrap 5 */
        .select2-container .select2-selection--single {
            height: 48px !important;
            border-radius: 10px !important;
            border: 1px solid #dee2e6 !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 .75rem !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: normal !important;
            color: #212529 !important;
            padding-left: 0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 46px !important;
            right: 8px !important;
        }

        .select2-container {
            width: 100% !important;
        }

        /* Foco igual Bootstrap */
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--open .select2-selection--single {
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, .15) !important;
        }

        /* Dropdown */
        .select2-dropdown {
            border-radius: 10px !important;
            border: 1px solid #dee2e6 !important;
        }

        .select2-search__field {
            border-radius: 6px !important;
        }
    </style>

</head>

<body class="d-flex flex-column min-vh-100">

    <!-- HEADER -->
    <header>
        <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark py-0">

            <div class="container-fluid p-0">

                <div class="collapse navbar-collapse align-items-center" id="navbarCollapse">

                    <!-- LOGO -->
                    <img src="imagens/logo_ceara.jpg" alt="Logo do Ceará" width="90" height="90" class="me-3">

                    <!-- MENUS -->
                    <ul class="navbar-nav ms-auto me-5 mb-2 mb-md-0">

                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                Início
                            </a>
                        </li>

                        <!-- ADMINISTRAÇÃO -->
                        <?php

                        $idUsuario = $_SESSION["id"];

                        $dados = mysqli_query(
                            $conection,
                            "SELECT permissao_administrador
                                FROM usuarios
                                WHERE id = '$idUsuario'"
                        );

                        $arrayDados = mysqli_fetch_assoc($dados);

                        if ($arrayDados && $arrayDados["permissao_administrador"] == 1) {

                            echo "
                                    <li class='nav-item dropdown'>

                                        <a class='nav-link dropdown-toggle'
                                        id='navbarDropdownTurmas'
                                        role='button'
                                        data-bs-toggle='dropdown'
                                        aria-expanded='false'
                                        href='#'>

                                            Administração

                                        </a>

                                        <ul class='dropdown-menu'>

                                            <li>
                                                <a class='dropdown-item text-dark'
                                                href='#'
                                                onclick=\"carregarPagina('paginas/series.php')\">
                                                Séries
                                                </a>
                                            </li>

                                            <li>
                                                <a class='dropdown-item text-dark'
                                                href='#'
                                                onclick=\"carregarPagina('paginas/cursos.php')\">
                                                Cursos
                                                </a>
                                            </li>

                                            <li>
                                                <a class='dropdown-item text-dark'
                                                href='#'
                                                onclick=\"carregarPagina('paginas/alunos.php')\">
                                                Alunos
                                                </a>
                                            </li>

                                            <li>
                                                <a class='dropdown-item text-dark'
                                                href='#'
                                                onclick=\"carregarPagina('paginas/usuarios.php')\">
                                                Usuários
                                                </a>
                                            </li>

                                        </ul>

                                    </li>
                                    ";
                        }

                        ?>



                        <!-- AUTORIZAÇÕES -->
                        <li class="nav-item dropdown">

                            <a class="nav-link dropdown-toggle" id="navbarDropdownSeries" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false" href="#">

                                Autorizações

                            </a>

                            <ul class="dropdown-menu">

                                <li>
                                    <a class="dropdown-item text-dark" href="#" data-bs-toggle="modal"
                                        data-bs-target="#emitirAutorizacao"
                                        onclick="carregarPagina('paginas/autorizacoes.php')">

                                        Emitir

                                    </a>
                                </li>

                            </ul>

                        </li>

                    </ul>



                    <!-- USUÁRIO + SAIR -->
                    <div class="d-flex align-items-center me-4">

                        <?php
                        $nome = $_SESSION["nome"];
                        echo "<span class='text-white me-3'>Olá, $nome!</span>";
                        ?>

                        <a href="#" class="logout-link text-danger fs-4" data-bs-toggle="modal"
                            data-bs-target="#logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

        </nav>
    </header>

    <!-- MODAL LOGOUT -->
    <div class="modal fade" id="logout" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        Sair

                    </h5>

                    <button class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    Deseja sair do sistema?

                </div>

                <div class="modal-footer">

                    <button class="btn btn-secondary" data-bs-dismiss="modal">

                        Não

                    </button>

                    <a href="logout.php" class="btn btn-danger">

                        Sim

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- CONTEÚDO -->
    <main class="flex-grow-1 d-flex justify-content-center align-items-start">

        <div class="container mt-5" id="conteudoPrincipal">

            <?php

            $totalDs = mysqli_fetch_assoc(
                mysqli_query($conection, "SELECT COUNT(*) AS total FROM alunos a WHERE a.id_curso = 1")
            );

            $totalEletro = mysqli_fetch_assoc(
                mysqli_query($conection, "SELECT COUNT(*) AS total FROM alunos a WHERE a.id_curso = 2")
            );

            $totalMulti = mysqli_fetch_assoc(
                mysqli_query($conection, "SELECT COUNT(*) AS total FROM alunos a WHERE a.id_curso = 3")
            );

            $totalPav = mysqli_fetch_assoc(
                mysqli_query($conection, "SELECT COUNT(*) AS total FROM alunos a WHERE a.id_curso = 4")
            );

            ?>

            <?php
            $totalEntrada = mysqli_fetch_assoc(
                mysqli_query($conection, "
                                    SELECT COUNT(*) AS total
                                    FROM autorizacao
                                    WHERE status_id = 1
                                    AND data_vigencia >= CURDATE()
                                ")
            );

            $totalSaida = mysqli_fetch_assoc(
                mysqli_query($conection, "
                                    SELECT COUNT(*) AS total
                                    FROM autorizacao
                                    WHERE status_id = 2
                                    AND data_vigencia >= CURDATE()
                                ")
            );

            $totalAlmoco = mysqli_fetch_assoc(
                mysqli_query($conection, "
                                    SELECT COUNT(*) AS total
                                    FROM autorizacao
                                    WHERE status_id = 3
                                    AND data_vigencia >= CURDATE()
                                ")
            );

            $totalRetorno = mysqli_fetch_assoc(
                mysqli_query($conection, "
                                    SELECT COUNT(*) AS total
                                    FROM autorizacao
                                    WHERE status_id = 4
                                    AND data_vigencia >= CURDATE()
                                ")
            );

            $totalFardamento = mysqli_fetch_assoc(
                mysqli_query($conection, "
                                    SELECT COUNT(*) AS total
                                    FROM autorizacao
                                    WHERE status_id = 5
                                    AND data_vigencia >= CURDATE()
                                ")
            );

            $totalOutros = mysqli_fetch_assoc(
                mysqli_query($conection, "
                                    SELECT COUNT(*) AS total
                                    FROM autorizacao
                                    WHERE status_id = 6
                                    AND data_vigencia >= CURDATE()
                                ")
            );
            ?>

            <?php
            if (isset($_SESSION['mensagem'])) {

                echo '<div class="alerta-temporario">' . $_SESSION['mensagem'] . '</div>';

                unset($_SESSION['mensagem']);
            }

            if (isset($_SESSION['mensagemAtualizar'])) {

                echo '<div class="alerta-temporario">' . $_SESSION['mensagemAtualizar'] . '</div>';

                unset($_SESSION['mensagemAtualizar']);
            }

            if (isset($_SESSION['mensagemDeletar'])) {

                echo '<div class="alerta-temporario">' . $_SESSION['mensagemDeletar'] . '</div>';

                unset($_SESSION['mensagemDeletar']);
            }

            if (isset($_SESSION['mensagemErro'])) {

                echo '<div class="alerta-temporario">' . $_SESSION['mensagemErro'] . '</div>';

                unset($_SESSION['mensagemErro']);
            }

            if (isset($_SESSION['mensagemErroImportar'])) {

                echo '<div class="alerta-temporario">' . $_SESSION['mensagemErroImportar'] . '</div>';

                unset($_SESSION['mensagemErroImportar']);
            }

            if (isset($_SESSION['mensagemErroImportarNaoEncontrado'])) {

                echo '<div class="alerta-temporario">' . $_SESSION['mensagemErroImportarNaoEncontrado'] . '</div>';

                unset($_SESSION['mensagemErroImportarNaoEncontrado']);
            }

            if (isset($_SESSION['mensagemSucessoImportacao'])) {

                echo '<div class="alerta-temporario">' . $_SESSION['mensagemSucessoImportacao'] . '</div>';

                unset($_SESSION['mensagemSucessoImportacao']);
            }

            ?>



            <div class="row g-4 mt-4 mb-5">

                <h1 class="display-6 fw-bold text-dark mb-4 border-bottom pb-2">
                    <i class="bi bi-mortarboard-fill text-primary me-2"></i>
                    Total de Alunos por Curso
                </h1>

                <!-- ALUNOS -->
                <div class="col-md-3">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center">

                            <i class="bi bi-pc-display display-4 text-primary"></i>

                            <h5 class="mt-3">
                                DS
                            </h5>

                            <h2 class="fw-bold">
                                <?= $totalDs['total'] ?>
                            </h2>

                            <small class="text-muted">
                                Desenvolvimento de Sistemas
                            </small>

                        </div>

                    </div>

                </div>

                <!-- CURSOS -->
                <div class="col-md-3">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center">

                            <i class="bi bi-nut-fill display-4 text-success"></i>

                            <h5 class="mt-3">
                                ELETRO
                            </h5>

                            <h2 class="fw-bold">
                                <?= $totalEletro['total'] ?>
                            </h2>

                            <small class="text-muted">
                                Eletromecânica
                            </small>

                        </div>

                    </div>

                </div>

                <!-- SÉRIES -->
                <div class="col-md-3">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center">

                            <i class="bi bi-phone-fill display-4 text-warning"></i>

                            <h5 class="mt-3">
                                MULTI
                            </h5>

                            <h2 class="fw-bold">
                                <?= $totalMulti['total'] ?>
                            </h2>

                            <small class="text-muted">
                                Multimídia
                            </small>

                        </div>

                    </div>

                </div>

                <!-- AUTORIZAÇÕES -->
                <div class="col-md-3">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center">

                            <i class="bi bi-camera-video-fill display-4 text-danger"></i>

                            <h5 class="mt-3">
                                PAV
                            </h5>

                            <h2 class="fw-bold">
                                <?= $totalPav['total'] ?>
                            </h2>

                            <small class="text-muted">
                                Produção de Aúdio e Vídeo
                            </small>

                        </div>

                    </div>

                </div>

            </div>



            <?php

            $nomesMeses = [
                0 => 'Jan',
                1 => 'Fev',
                2 => 'Mar',
                3 => 'Abr',
                4 => 'Mai',
                5 => 'Jun',
                6 => 'Jul',
                7 => 'Ago',
                8 => 'Set',
                9 => 'Out',
                10 => 'Nov',
                11 => 'Dez'
            ];

            $mesesBanco = [];
            $meses = [];
            $dadosDs = [];
            $dadosEletro = [];
            $dadosMulti = [];
            $dadosPav = [];

            /*
    Busca todos os meses que possuem autorizações
*/
            $sqlMeses = mysqli_query($conection, "
    SELECT DISTINCT
        MONTH(data_emissao) AS mes,
        YEAR(data_emissao) AS ano
    FROM autorizacao
    ORDER BY ano ASC, mes ASC
");

            while ($linha = mysqli_fetch_assoc($sqlMeses)) {

                $mes = (int)$linha['mes'];

                $mesesBanco[] = [
                    'mes' => $mes,
                    'ano' => (int)$linha['ano']
                ];

                $meses[] = $nomesMeses[$mes] ?? 'Desconhecido';
            }

            /*
    Monta os dados dos cursos para cada mês encontrado
*/
            foreach ($mesesBanco as $periodo) {

                $mes = $periodo['mes'];
                $ano = $periodo['ano'];

                // DS
                $sql = mysqli_query($conection, "
        SELECT COUNT(*) total
        FROM autorizacao a
        INNER JOIN alunos al ON al.id = a.id_aluno
        WHERE al.id_curso = 1
        AND MONTH(a.data_emissao) = $mes
        AND YEAR(a.data_emissao) = $ano
    ");

                $dadosDs[] = (int) mysqli_fetch_assoc($sql)['total'];

                // Eletromecânica
                $sql = mysqli_query($conection, "
        SELECT COUNT(*) total
        FROM autorizacao a
        INNER JOIN alunos al ON al.id = a.id_aluno
        WHERE al.id_curso = 2
        AND MONTH(a.data_emissao) = $mes
        AND YEAR(a.data_emissao) = $ano
    ");

                $dadosEletro[] = (int) mysqli_fetch_assoc($sql)['total'];

                // Multimídia
                $sql = mysqli_query($conection, "
        SELECT COUNT(*) total
        FROM autorizacao a
        INNER JOIN alunos al ON al.id = a.id_aluno
        WHERE al.id_curso = 3
        AND MONTH(a.data_emissao) = $mes
        AND YEAR(a.data_emissao) = $ano
    ");

                $dadosMulti[] = (int) mysqli_fetch_assoc($sql)['total'];

                // PAV
                $sql = mysqli_query($conection, "
        SELECT COUNT(*) total
        FROM autorizacao a
        INNER JOIN alunos al ON al.id = a.id_aluno
        WHERE al.id_curso = 4
        AND MONTH(a.data_emissao) = $mes
        AND YEAR(a.data_emissao) = $ano
    ");

                $dadosPav[] = (int) mysqli_fetch_assoc($sql)['total'];
            }

            ?>
            <div class="row g-4 mb-5">

                <h1 class="display-6 fw-bold text-dark mb-4 border-bottom pb-2">
                    <i class="bi bi-clock-history text-warning me-2"></i>
                    Autorizações Ativas
                </h1>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-box-arrow-in-right display-4 text-success"></i>
                            <h5 class="mt-3">Entrada</h5>
                            <h2 class="fw-bold"><?= $totalEntrada['total'] ?></h2>
                            <small class="text-muted">Autorizações ativas</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-box-arrow-right display-4 text-danger"></i>
                            <h5 class="mt-3">Saída</h5>
                            <h2 class="fw-bold"><?= $totalSaida['total'] ?></h2>
                            <small class="text-muted">Autorizações ativas</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-cup-hot-fill display-4 text-warning"></i>
                            <h5 class="mt-3">Almoço/Lanche</h5>
                            <h2 class="fw-bold"><?= $totalAlmoco['total'] ?></h2>
                            <small class="text-muted">Autorizações ativas</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-arrow-repeat display-4 text-primary"></i>
                            <h5 class="mt-3">Saída com Retorno</h5>
                            <h2 class="fw-bold"><?= $totalRetorno['total'] ?></h2>
                            <small class="text-muted">Autorizações ativas</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-person-x-fill display-4 text-secondary"></i>
                            <h5 class="mt-3">Fardamento Incompleto</h5>
                            <h2 class="fw-bold"><?= $totalFardamento['total'] ?></h2>
                            <small class="text-muted">Autorizações ativas</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-three-dots display-4 text-dark"></i>
                            <h5 class="mt-3">Outros</h5>
                            <h2 class="fw-bold"><?= $totalOutros['total'] ?></h2>
                            <small class="text-muted">Autorizações ativas</small>
                        </div>
                    </div>
                </div>


            </div>

        </div>

        </div>

    </main>

    <!-- RODAPÉ -->
    <footer class="footer py-3 mt-auto">

        <div class="container d-flex justify-content-between align-items-center flex-wrap">

            <!-- ESQUERDA -->
            <div>
                <span>&copy; <?= date('Y') ?> Desenvolvido por Vitor Hugo</span>
            </div>

            <!-- DIREITA -->
            <div class="text-end">
                <?php
                $ultimoAcesso = mysqli_query($conection, "
                SELECT a.data, u.nome
                FROM auditoria a
                INNER JOIN usuarios u ON u.id = a.id_usuario
                ORDER BY a.data DESC
                LIMIT 1 OFFSET 1;
            ");

                $acesso = mysqli_fetch_assoc($ultimoAcesso);
                if ($acesso) { ?>
                    <small>
                        Último acesso:
                        <strong>
                            <?= date('d/m/Y H:i', strtotime($acesso['data'])) ?>
                        </strong>
                        — <?= htmlspecialchars($acesso['nome']) ?>
                    </small>
                <?php } ?>
            </div>

        </div>

    </footer>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ANO AUTOMÁTICO -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const alertas = document.querySelectorAll('.alerta-temporario');

            if (alertas.length > 0) {
                setTimeout(function() {
                    alertas.forEach(function(alerta) {
                        alerta.style.transition = "opacity 0.5s ease";
                        alerta.style.opacity = "0";
                        setTimeout(() => alerta.remove(), 500);
                    });
                }, 2000); // 2000 milissegundos = 2 segundos
            }
        });

        document.addEventListener("click", function(event) {

            const botao = event.target.closest("[data-bs-target='#editarSerie']");

            if (!botao) return;

            const id = botao.getAttribute("data-id");
            const nome = botao.getAttribute("data-nome");

            document.getElementById("idSerie").value = id;
            document.getElementById("editarNomeSerie").value = nome;

        });

        document.addEventListener("click", function(event) {

            const botao = event.target.closest("[data-bs-target='#editarCurso']");

            if (!botao) return;

            document.getElementById("idCurso").value =
                botao.getAttribute("data-id");

            document.getElementById("editarNomeCurso").value =
                botao.getAttribute("data-nome");

        });

        document.addEventListener("click", function(event) {

            const botao = event.target.closest("[data-bs-target='#editarUsuario']");

            if (!botao) return;

            const id = botao.getAttribute("data-id");
            const nome = botao.getAttribute("data-nome");
            const usuario = botao.getAttribute("data-nome-usuario");
            const email = botao.getAttribute("data-email");
            const ip = botao.getAttribute("data-ip");
            const admin = botao.getAttribute("data-admin");

            document.getElementById("idUsuario").value = id;
            document.getElementById("editarNome").value = nome;
            document.getElementById("editarNomeUsuario").value = usuario;
            document.getElementById("editarEmailUsuario").value = email;
            document.getElementById("editarIpUsuario").value = ip;

            document.getElementById("editarPermissaoAdmin").checked = (admin == 1);

        });

        document.addEventListener("click", function(event) {

            const botao = event.target.closest("[data-bs-target='#editarAluno']");

            if (!botao) return;

            const id = botao.getAttribute("data-id");
            const matricula = botao.getAttribute("data-matricula");
            const nome = botao.getAttribute("data-nome");
            const id_serie = botao.getAttribute("data-serie");
            const id_curso = botao.getAttribute("data-curso");

            document.getElementById("idAluno").value = id;
            document.getElementById("editarMatricula").value = matricula;
            document.getElementById("editarNome").value = nome;
            document.getElementById("serieEditar").value = id_serie;
            document.getElementById("cursoEditar").value = id_curso;

        });

        document.addEventListener("click", function(event) {

            const botao = event.target.closest("[data-bs-target='#editarAutorizacao']");

            if (!botao) return;

            const id = botao.getAttribute("data-id");
            const aluno = botao.getAttribute("data-aluno");
            const tipo = botao.getAttribute("data-tipo");
            const hora = botao.getAttribute("data-hora");
            const descricao = botao.getAttribute("data-descricao");
            const dataVigencia = botao.getAttribute("data-vigencia");

            // preencher campos primeiro
            document.getElementById("idAutorizacao").value = id;
            $('#alunoEditar').val(aluno).trigger('change');
            document.getElementById("tipoEditar").value = tipo;
            document.getElementById("horaEditar").value = hora;
            document.getElementById("descricaoEditar").value = descricao;
            document.getElementById("dataVigenciaEditar").value = dataVigencia.split(" ")[0];;

            // depois lógica visual
            mostrarOutrosEditar(tipo);
            controlarHora(tipo, 'divHoraEditar');

        });

        function mostrarOutros(valor) {

            const divOutros = document.getElementById("divOutros");
            const campoOutros = document.getElementById("outros");

            if (valor === "6") {
                divOutros.style.display = "block";
                campoOutros.required = true;
            } else {
                divOutros.style.display = "none";
                campoOutros.required = false;
                campoOutros.value = "";
            }

        }

        function mostrarOutrosEditar(valor) {

            const divOutros = document.getElementById("divOutrosEditar");
            const campoOutros = document.getElementById("outrosEditar");

            if (valor == "6") {

                divOutros.style.display = "block";
                campoOutros.required = true;

            } else {

                divOutros.style.display = "none";
                campoOutros.required = false;
                campoOutros.value = "";

            }

        }

        document.addEventListener("click", function(e) {

            const botao = e.target.closest(".btn-imprimir");

            if (!botao) return;

            const aluno = botao.dataset.aluno;
            const turma = botao.dataset.turma;
            const tipo = botao.dataset.tipo;
            const hora = botao.dataset.hora;
            const descricao = botao.dataset.descricao;
            const emissao = new Date(botao.dataset.emissao);

            const emissaoBR = emissao.toLocaleDateString('pt-BR', {
                timeZone: 'UTC'
            });

            const vigencia = new Date(botao.dataset.vigencia);

            const vigenciaBR = vigencia.toLocaleDateString('pt-BR', {
                timeZone: 'UTC'
            });

            document.getElementById("conteudoAutorizacao").innerHTML = `
                <style>
                    @media print {
                        @page {
                            size: 58mm auto; /* Força o tamanho da página para bobina de 58mm */
                            margin: 0;       /* Limpa margens do navegador (evita cortar e centraliza) */
                        }
                        body {
                            margin: 0;
                            padding: 0;
                        }
                        /* Esconde os botões e o fundo cinza da modal na hora de imprimir */
                        .modal-footer, .btn, .btn-close, .d-print-none {
                            display: none !important;
                        }
                    }
                </style>

                <div style="
                    width: 52mm; /* Reduzido para 52mm para dar margem de segurança física no papel */
                    margin: 0 auto;
                    padding: 4mm 0; /* Pequeno espaçamento no topo e fim para o corte da guilhotina */
                    font-family: 'Courier New', Courier, monospace; /* Fonte padrão de cupom fiscal */
                    font-size: 11px; /* Tamanho otimizado para leitura nítida em 58mm */
                    line-height: 1.3;
                    color: #000;
                    background: #fff;
                ">

                    <div style="text-align:center; margin-bottom: 5px;">
                        <strong style="font-size:14px; letter-spacing: 1px;">
                            AUTORIZAÇÃO
                        </strong>
                    </div>

                    <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                    <strong>ALUNO:</strong><br>
                    ${aluno}

                    <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                    <strong>TURMA:</strong><br>
                    ${turma}

                    <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                    <strong>TIPO:</strong><br>
                    ${tipo}

                    <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                    <strong>HORA:</strong><br>
                    ${hora || "--:--"}

                    <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                    <div style="
                        text-align:center;
                        border:1px dashed #000;
                        padding:4px;
                        margin: 5px 0;
                        font-size: 10px;
                    ">
                        <strong>EMISSÃO:</strong> ${emissaoBR}<br>
                        <strong>VÁLIDA ATÉ:</strong> ${vigenciaBR}
                    </div>

                    <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                    <strong>OBSERVAÇÃO:</strong><br>
                    <span style="word-wrap: break-word;">${descricao || "Nenhuma"}</span>

                    <br><br><br>

                    <div style="text-align:center; font-size: 10px;">
                        ___________________________
                        <br>
                        <strong style="font-size: 11px;">NÚCLEO GESTOR</strong>
                    </div>

                </div>
            `;
        });

        function controlarHora(tipo, idDivHora) {

            const divHora = document.getElementById(idDivHora);
            const campoHora = divHora.querySelector("input");

            // 4 = Saída com Retorno
            // 5 = Fardamento Incompleto
            if (tipo == "4" || tipo == "5") {

                divHora.style.display = "none";
                campoHora.required = false;
                campoHora.value = "";

            } else {

                divHora.style.display = "block";
                campoHora.required = true;

            }

        }


        // =========================
        // ANO AUTOMÁTICO RODAPÉ
        // =========================
        const rodapeAno = document.getElementById("rodapeAno");

        if (rodapeAno) {
            rodapeAno.innerHTML = new Date().getFullYear();
        }

        async function carregarPagina(pagina) {

            const resposta = await fetch(pagina);
            const html = await resposta.text();

            document.getElementById("conteudoPrincipal").innerHTML = html;

            iniciarSelects();

            const input = document.getElementById("pesquisarAluno");

            if (input) {

                input.focus();

                const fim = input.value.length;

                input.setSelectionRange(fim, fim);

            }

        }

        document.addEventListener("input", function(event) {

            if (event.target.id !== "pesquisarSerie") return;

            const texto = event.target.value.toLowerCase();

            const linhas = document.querySelectorAll("#tabelaSeries tr");

            linhas.forEach(function(linha) {

                const nome = linha.querySelector("td").textContent.toLowerCase();

                linha.style.display =
                    nome.includes(texto) ? "" : "none";

            });

        });

        document.addEventListener("input", function(event) {

            if (event.target.id !== "pesquisarCurso") return;

            const texto = event.target.value.toLowerCase();

            const linhas = document.querySelectorAll("#tabelaCursos tr");

            linhas.forEach(function(linha) {

                const nome = linha.querySelector("td").textContent.toLowerCase();

                linha.style.display =
                    nome.includes(texto) ? "" : "none";

            });

        });

        let timeoutPesquisa;

        document.addEventListener("input", function(event) {

            if (event.target.id !== "pesquisarAluno") return;

            clearTimeout(timeoutPesquisa);

            timeoutPesquisa = setTimeout(() => {

                carregarPagina(
                    "paginas/alunos.php?pagina=1&pesquisa=" +
                    encodeURIComponent(event.target.value)
                );

            }, 500);

        });

        document.addEventListener("change", function(event) {

            if (event.target.id === "arquivoCSV") {

                alert("Arquivo selecionado");

                if (event.target.files.length > 0) {
                    document.getElementById("formImportar").submit();
                }

            }

        });

        document.addEventListener("input", function(event) {

            if (event.target.id !== "pesquisarUsuario") return;

            const texto = event.target.value.toLowerCase();

            const linhas = document.querySelectorAll("#tabelaUsuarios tr");

            linhas.forEach(function(linha) {

                const nome = linha.querySelector("td").textContent.toLowerCase();

                linha.style.display =
                    nome.includes(texto) ? "" : "none";

            });

        });

        document.addEventListener("input", function(event) {

            if (event.target.id !== "pesquisarAutorizacao") return;

            const texto = event.target.value.toLowerCase();

            const linhas = document.querySelectorAll("#tabelaAutorizacoes tr");

            linhas.forEach(function(linha) {

                const nome = linha.cells[2].textContent.toLowerCase();

                linha.style.display =
                    nome.includes(texto) ? "" : "none";

            });

        });

        $(document).ready(function() {

            $('#aluno').select2({
                dropdownParent: $('#cadastrarAutorizacao'),
                placeholder: "Digite o nome do aluno",
                width: '100%'
            });

        });

        function imprimirAutorizacao() {

            const conteudo = document.getElementById('conteudoAutorizacao').innerHTML;

            const janela = window.open('', '_blank', 'width=900,height=700');

            janela.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Autorização</title>

            <link rel="stylesheet"
                href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">

            <link rel="stylesheet"
                href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

            <style>
               body{
    margin:0;
    padding:5px;
    font-family:Arial,sans-serif;
    font-size:12px;
}

@media print{
    body{
        width:58mm;
    }
}
            </style>

        </head>

        <body>

            ${conteudo}

        </body>

        </html>
    `);

            janela.document.close();

            janela.onload = function() {

                janela.focus();
                janela.print();
                janela.close();

            };
        }

        document.getElementById("pesquisarAlunoDashboard")
            .addEventListener("input", function() {

                let texto = this.value;

                fetch(
                        "paginas/buscaAluno.php?texto=" +
                        encodeURIComponent(texto)
                    )
                    .then(response => response.text())
                    .then(html => {

                        document.getElementById(
                            "resultadoAluno"
                        ).innerHTML = html;

                    });

            });

        function iniciarSelects() {

            $('#aluno').select2({
                dropdownParent: $('#cadastrarAutorizacao'),
                placeholder: 'Digite o nome do aluno...',
                allowClear: true,
                width: '100%'
            });

            $('#alunoEditar').select2({
                dropdownParent: $('#editarAutorizacao'),
                placeholder: 'Digite o nome do aluno...',
                allowClear: true,
                width: '100%'
            });

        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <div class="toast-container position-fixed top-0 end-0 p-3">

        <div id="toastMensagem" class="toast align-items-center border-0" role="alert" aria-live="assertive"
            aria-atomic="true">

            <div class="d-flex">

                <div class="toast-body" id="toastTexto"></div>

                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>

            </div>

        </div>

    </div>



</body>

</html>