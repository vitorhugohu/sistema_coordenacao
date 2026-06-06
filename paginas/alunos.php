<?php
include("../conexao.php");

$limite = 10;

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

$inicio = ($pagina - 1) * $limite;

$pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';

$where = '';

if (!empty($pesquisa)) {
    $pesquisa = mysqli_real_escape_string($conection, $pesquisa);

    $where = "
        WHERE alunos.nome LIKE '%$pesquisa%'
        OR alunos.matricula LIKE '%$pesquisa%'
    ";
}
?>

<div class="card shadow-sm border-0">

    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">

        <div>
            <h3 class="fw-bold mb-0">
                Alunos
            </h3>

            <small class="text-muted">
                Gerencie os alunos cadastrados no sistema
            </small>
        </div>

        <div class="d-flex gap-2 align-items-center">

            <form id="formImportar" action="paginas/importar.php" method="POST" enctype="multipart/form-data">

                <input type="file" id="arquivoCSV" name="arquivoCSV" accept=".csv" style="display:none">

                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('arquivoCSV').click();">
                    Importar
                </button>

            </form>


            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cadastrarAlunos">

                <i class="bi bi-plus-lg"></i>
                Cadastrar

            </button>

            <input type="text" id="pesquisarAluno" class="form-control" placeholder="Pesquisar Aluno"
                value="<?= htmlspecialchars($pesquisa) ?>" style="width: 170px;">

        </div>

    </div>

    <!-- TABELA ALUNO -->
    <div class="card-body">

        <table class="table table-hover align-middle">

            <thead>

                <tr>
                    <th>Matrícula</th>
                    <th>Nome</th>
                    <th>Série</th>
                    <th>Curso</th>
                    <th class="text-center">Total de autorizações</th>
                    <th class="text-end">Ações</th>
                </tr>

            </thead>

            <tbody id="tabelaAlunos">

                <?php
                // 1. Ajustamos a Query para contar as autorizações
                $dados = mysqli_query($conection, "
    SELECT 
        alunos.id,
        alunos.matricula,
        alunos.nome,
        alunos.id_serie,
        alunos.id_curso,
        series.nome AS serie_nome,
        cursos.nome AS curso_nome,
        COUNT(autorizacao.id) AS total_autorizacoes
    FROM alunos
    INNER JOIN series ON series.id = alunos.id_serie
    INNER JOIN cursos ON cursos.id = alunos.id_curso
    LEFT JOIN autorizacao ON autorizacao.id_aluno = alunos.id
    $where
    GROUP BY 
        alunos.id,
        alunos.matricula,
        alunos.nome,
        alunos.id_serie,
        alunos.id_curso,
        series.nome,
        cursos.nome
    ORDER BY alunos.nome
    LIMIT $inicio, $limite
");

                while ($resultado = mysqli_fetch_assoc($dados)) {

                    echo "<tr>";

                    echo "<td>" . $resultado["matricula"] . "</td>";

                    echo "<td>" . $resultado["nome"] . "</td>";

                    echo "<td>" . $resultado["serie_nome"] . "</td>";

                    echo "<td>" . $resultado["curso_nome"] . "</td>";

                    // 2. Substituímos o "0" pela coluna nova criada na Query
                    echo "<td class='text-center'>" . $resultado["total_autorizacoes"] . "</td>";

                    echo "<td class='text-end'>

        <div class='d-flex justify-content-end align-items-center'>

            <a class='text-danger me-3 link-excluir'
                href='deletarAluno.php?id=" . $resultado["id"] . "'>

                <i class='bi bi-trash3 deletar'></i>

            </a>

            <a class='text-primary link-editar'
                href='#'
                data-bs-toggle='modal'
                data-bs-target='#editarAluno'
                data-id='" . $resultado["id"] . "'
                data-matricula='" . $resultado["matricula"] . "'
                data-nome='" . htmlspecialchars($resultado["nome"], ENT_QUOTES) . "'
                data-serie='" . $resultado["id_serie"] . "'
                data-curso='" . $resultado["id_curso"] . "'>

                <i class='bi bi-pencil editar'></i>

            </a>

        </div>

    </td>";

                    echo "</tr>";
                }
                ?>

            </tbody>

        </table>

        <?php

        $totalRegistros = mysqli_fetch_assoc(
            mysqli_query(
                $conection,
                "SELECT COUNT(*) AS total
                    FROM alunos
                    $where"
            )
        );

        $totalPaginas = ceil($totalRegistros['total'] / $limite);

        ?>

        <?php

        $inicioPaginacao = max(1, $pagina - 2);
        $fimPaginacao = min($totalPaginas, $pagina + 2);

        ?>

        <nav class="mt-3">
            <ul class="pagination justify-content-center flex-wrap">

                <!-- Anterior -->
                <?php if ($pagina > 1) { ?>
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/alunos.php?pagina=<?= $pagina - 1 ?>')">
                            &laquo;
                        </a>
                    </li>
                <?php } ?>

                <!-- Primeira página -->
                <?php if ($inicioPaginacao > 1) { ?>

                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/alunos.php?pagina=1')">
                            1
                        </a>
                    </li>

                    <?php if ($inicioPaginacao > 2) { ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php } ?>

                <?php } ?>

                <!-- Páginas próximas -->
                <?php for ($i = $inicioPaginacao; $i <= $fimPaginacao; $i++) { ?>

                    <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">

                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/alunos.php?pagina=<?= $i ?>')">
                            <?= $i ?>
                        </a>

                    </li>

                <?php } ?>

                <!-- Última página -->
                <?php if ($fimPaginacao < $totalPaginas) { ?>

                    <?php if ($fimPaginacao < ($totalPaginas - 1)) { ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php } ?>

                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/alunos.php?pagina=<?= $totalPaginas ?>')">
                            <?= $totalPaginas ?>
                        </a>
                    </li>

                <?php } ?>

                <!-- Próxima -->
                <?php if ($pagina < $totalPaginas) { ?>
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/alunos.php?pagina=<?= $pagina + 1 ?>')">
                            &raquo;
                        </a>
                    </li>
                <?php } ?>

            </ul>
        </nav>

    </div>
</div>

<!-- MODAL EDITAR ALUNO -->
<div class="modal fade" id="editarAluno" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 shadow-sm">

            <form id="formEditar" action="atualizarAluno.php" method="POST" enctype="multipart/form-data">

                <div class="modal-header border-0 pb-0">

                    <h4 class="fw-bold">
                        Editar aluno
                    </h4>

                    <button type="button" class="btn btn-secondary"
                        onclick="document.getElementById('arquivoCSV').click();">
                        Importar
                    </button>

                </div>

                <div class="modal-body">

                    <input type="hidden" id="idAluno" name="idAluno">

                    <div class="row">

                        <!-- MATRÍCULA -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">Matrícula</label>

                            <input type="text" class="form-control" id="editarMatricula" name="editarMatricula" required
                                maxlength="20" placeholder="Digite a matrícula">

                        </div>

                        <!-- NOME -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">Nome</label>

                            <input type="text" class="form-control" id="editarNome" name="editarNome" required
                                maxlength="150" placeholder="Digite o nome do aluno">

                        </div>

                    </div>

                    <div class="row">

                        <!-- SÉRIE -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">Série</label>

                            <select class="form-select" id="serieEditar" name="serieEditar" required>

                                <option value="" disabled>Selecione a série</option>

                                <?php
                                $series = mysqli_query($conection, "SELECT * FROM series");
                                while ($serie = mysqli_fetch_assoc($series)) {
                                    echo "<option value='{$serie['id']}'>{$serie['nome']}</option>";
                                }
                                ?>

                            </select>

                        </div>

                        <!-- CURSO -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">Curso</label>

                            <select class="form-select" id="cursoEditar" name="cursoEditar" required>

                                <option value="" disabled>Selecione o curso</option>

                                <?php
                                $cursos = mysqli_query($conection, "SELECT * FROM cursos");
                                while ($curso = mysqli_fetch_assoc($cursos)) {
                                    echo "<option value='{$curso['id']}'>{$curso['nome']}</option>";
                                }
                                ?>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="modal-footer border-0">

                    <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary flex-fill">
                        Salvar alterações
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- MODAL CADASTRAR ALUNO -->
<div class="modal fade" id="cadastrarAlunos" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 shadow-sm">

            <form method="POST" action="cadastroAluno.php">

                <div class="modal-header border-0 pb-0">

                    <h4 class="fw-bold">
                        Cadastrar aluno
                    </h4>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <!-- MATRÍCULA -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">Matrícula</label>

                            <input type="text" class="form-control" name="matricula" required maxlength="20"
                                placeholder="Digite a matrícula">

                        </div>

                        <!-- NOME -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">Nome</label>

                            <input type="text" class="form-control" name="nome" required maxlength="150"
                                placeholder="Digite o nome do aluno">

                        </div>

                    </div>

                    <div class="row">

                        <!-- SÉRIE -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">Série</label>

                            <select class="form-select" name="serie" required>

                                <option value="" disabled selected>Selecione a série</option>

                                <?php
                                $series = mysqli_query($conection, "SELECT * FROM series");
                                while ($serie = mysqli_fetch_assoc($series)) {
                                    echo "<option value='{$serie['id']}'>{$serie['nome']}</option>";
                                }
                                ?>

                            </select>

                        </div>

                        <!-- CURSO -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">Curso</label>

                            <select class="form-select" name="curso" required>

                                <option value="" disabled selected>Selecione o curso</option>

                                <?php
                                $cursos = mysqli_query($conection, "SELECT * FROM cursos");
                                while ($curso = mysqli_fetch_assoc($cursos)) {
                                    echo "<option value='{$curso['id']}'>{$curso['nome']}</option>";
                                }
                                ?>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="modal-footer border-0">

                    <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary flex-fill">
                        Salvar aluno
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>