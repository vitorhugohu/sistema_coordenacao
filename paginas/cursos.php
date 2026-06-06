<?php
include("../conexao.php");

$limite = 10;

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

$inicio = ($pagina - 1) * $limite;
?>

<div class="card shadow-sm border-0">

    <div class="card-header bg-white border-0">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h3 class="fw-bold mb-0">
                    Cursos
                </h3>

                <small class="text-muted">
                    Gerencie os cursos cadastrados no sistema
                </small>

            </div>

            <div class="d-flex gap-2 align-items-center">

                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cadastrarCursos">

                    <i class="bi bi-plus-lg"></i>
                    Cadastrar curso

                </button>

                <input type="text" id="pesquisarCurso" class="form-control" placeholder="Pesquisar"
                    style="width: 170px;">

            </div>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-hover align-middle">

            <thead>

                <tr>
                    <th>Nome</th>
                    <th class="text-end">Ações</th>
                </tr>

            </thead>

            <tbody id="tabelaCursos">

                <?php

                $dados = mysqli_query(
                    $conection,
                    "SELECT * FROM cursos
                        ORDER BY nome
                        LIMIT $inicio, $limite"
                );

                while ($resultado = mysqli_fetch_assoc($dados)) {

                    echo "<tr>";

                    echo "<td>" . $resultado["nome"] . "</td>";

                    echo "<td class='text-end'>

                        <div class='d-flex justify-content-end align-items-center'>

                            <a class='text-danger me-3 link-excluir'
                                href='deletarCurso.php?id=" . $resultado["id"] . "'>

                                <i class='bi bi-trash3 deletar'></i>

                            </a>

                            <a class='text-primary link-editar'
                                href='#'
                                data-bs-toggle='modal'
                                data-bs-target='#editarCurso'
                                data-id='" . $resultado["id"] . "'
                                data-nome='" . htmlspecialchars($resultado["nome"], ENT_QUOTES) . "'>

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
                "SELECT COUNT(*) AS total FROM cursos"
            )
        );

        $totalPaginas = ceil($totalRegistros['total'] / $limite);

        ?>

        <nav class="mt-3">

            <ul class="pagination justify-content-center">

                <?php if ($pagina > 1) { ?>

                <li class="page-item">

                    <a class="page-link" href="javascript:void(0)"
                        onclick="carregarPagina('paginas/cursos.php?pagina=<?= $pagina - 1 ?>')">
                        Anterior
                    </a>

                </li>

                <?php } ?>

                <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>

                <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">

                    <a class="page-link" href="javascript:void(0)"
                        onclick="carregarPagina('paginas/cursos.php?pagina=<?= $i ?>')">
                        <?= $i ?>
                    </a>

                </li>

                <?php } ?>

                <?php if ($pagina < $totalPaginas) { ?>

                <li class="page-item">

                    <a class="page-link" href="javascript:void(0)"
                        onclick="carregarPagina('paginas/cursos.php?pagina=<?= $pagina + 1 ?>')">
                        Próxima
                    </a>

                </li>

                <?php } ?>

            </ul>

        </nav>

    </div>
</div>

<!-- MODAL EDITAR CURSO -->
<div class="modal fade" id="editarCurso" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-sm">

            <form method="POST" action="atualizarCurso.php">

                <div class="modal-header border-0 pb-0">

                    <h4 class="fw-bold">
                        Editar curso
                    </h4>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <input type="hidden" id="idCurso" name="idCurso">

                    <!-- NOME -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Nome do curso <span class="text-danger">*</span>
                        </label>

                        <input type="text" class="form-control" id="editarNomeCurso" name="nomeCurso" required
                            maxlength="100" placeholder="Digite o nome do curso">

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

<!-- MODAL CADASTRAR CURSO -->
<div class="modal fade" id="cadastrarCursos" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-sm">

            <form method="POST" action="cadastroCurso.php">

                <div class="modal-header border-0 pb-0">

                    <h4 class="fw-bold">
                        Cadastrar curso
                    </h4>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <!-- NOME -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Nome do curso <span class="text-danger">*</span>
                        </label>

                        <input type="text" class="form-control" id="nome" name="nome" required maxlength="100"
                            placeholder="Digite o nome do curso">

                    </div>

                </div>

                <div class="modal-footer border-0">

                    <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary flex-fill">
                        Salvar curso
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>