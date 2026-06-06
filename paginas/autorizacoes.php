<?php
include("../conexao.php");

$limite = 10;

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

$inicio = ($pagina - 1) * $limite;
?>

<div class="card shadow-sm border-0">

    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">

        <div>
            <h3 class="fw-bold mb-0">
                Autorizações
            </h3>

            <small class="text-muted">
                Gerencie as autorizações emitidas para alunos
            </small>
        </div>

        <div class="d-flex gap-2 align-items-center">

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cadastrarAutorizacao">

                <i class="bi bi-plus-lg"></i>
                Cadastrar autorização

            </button>

            <input type="text" id="pesquisarAutorizacao" class="form-control" placeholder="Pesquisar"
                style="width: 170px;">

        </div>

    </div>

    <div class="card-body">

        <table class="table table-hover align-middle">

            <thead>

                <tr>
                    <th>Data de emissão</th>
                    <th>Data de vigência </th>
                    <th>Nome</th>
                    <th>Turma</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>

            </thead>

            <tbody id="tabelaAutorizacoes">

                <?php

                $dadosStatus = mysqli_query($conection, "SELECT * FROM autorizacoes_status");

                $status = [];

                while ($resultadoStatus = mysqli_fetch_assoc($dadosStatus)) {

                    $status[] = $resultadoStatus;
                }

                $dados = mysqli_query($conection, "
                    SELECT
                        autorizacao.*,
                        alunos.nome,
                        cursos.nome AS curso,
                        series.nome AS serie,
                        autorizacoes_status.nome AS tipo
                    FROM autorizacao
                    INNER JOIN alunos
                        ON alunos.id = autorizacao.id_aluno
                    INNER JOIN cursos
                        ON cursos.id = alunos.id_curso
                    INNER JOIN series
                        ON series.id = alunos.id_serie
                    INNER JOIN autorizacoes_status
                        ON autorizacoes_status.id = autorizacao.status_id
                    ORDER BY data_emissao desc
                    LIMIT $inicio, $limite
                ");

                while ($resultado = mysqli_fetch_assoc($dados)) {

                    echo "<tr>";

                    echo "<td>" . date("d/m/Y", strtotime($resultado["data_emissao"])) . "</td>";

                    echo "<td>" . date("d/m/Y", strtotime($resultado["data_vigencia"])) . "</td>";

                    echo "<td>" . $resultado["nome"] . "</td>";

                    echo "<td>" .
                        $resultado["curso"] .
                        " - " .
                        $resultado["serie"] .
                        "</td>";

                    echo "<td>" . $resultado["tipo"] . "</td>";

                    echo "<td>" .
                        (strtotime($resultado["data_vigencia"]) > time()
                            ? "Em andamento"
                            : "Concluído")
                        . "</td>";

                    echo "<td>

            <div class='d-flex align-items-center link-excluir'>

                <a class='text-danger me-3'
                    href='deletarAutorizacao.php?id=" . $resultado["id"] . "'>

                    <i class='bi bi-trash3 deletar'></i>

                </a>

            <a class='text-primary me-3 link-editar'
                    href='#'
                    data-bs-toggle='modal'
                    data-bs-target='#editarAutorizacao'
                    data-id='" . $resultado["id"] . "'
                    data-aluno='" . $resultado["id_aluno"] . "'
                    data-vigencia='" . $resultado["data_vigencia"] . "'
                    data-tipo='" . $resultado["status_id"] . "'
                    data-hora='" . substr($resultado["hora"], 0, 5) . "'
                    data-descricao='" . htmlspecialchars($resultado["descricao"], ENT_QUOTES) . "'>

                    <i class='bi bi-pencil editar'></i>

                </a>

            <a class='btn-imprimir link-imprimir'
                href='#'
                data-bs-toggle='modal'
                data-bs-target='#previaAutorizacao'
                data-aluno='" . htmlspecialchars($resultado["nome"], ENT_QUOTES) . "'
                data-turma='" . htmlspecialchars($resultado["curso"] . " - " . $resultado["serie"], ENT_QUOTES) . "'
                data-emissao='" . htmlspecialchars($resultado["data_emissao"], ENT_QUOTES) . "'
                data-vigencia='" . htmlspecialchars($resultado["data_vigencia"], ENT_QUOTES) . "'
                data-tipo='" . htmlspecialchars($resultado["tipo"], ENT_QUOTES) . "'
                data-hora='" . htmlspecialchars($resultado["hora"], ENT_QUOTES) . "'
                data-descricao='" . htmlspecialchars($resultado["descricao"], ENT_QUOTES) . "'>

                <i class='bi bi-printer'></i>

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
                "SELECT COUNT(*) AS total FROM autorizacao"
            )
        );

        $totalPaginas = ceil($totalRegistros['total'] / $limite);

        ?>

        <nav class="mt-3">

            <ul class="pagination justify-content-center">

                <?php if ($pagina > 1) { ?>

                    <li class="page-item">

                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/autorizacoes.php?pagina=<?= $pagina - 1 ?>')">
                            Anterior
                        </a>

                    </li>

                <?php } ?>

                <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>

                    <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">

                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/autorizacoes.php?pagina=<?= $i ?>')">
                            <?= $i ?>
                        </a>

                    </li>

                <?php } ?>

                <?php if ($pagina < $totalPaginas) { ?>

                    <li class="page-item">

                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/autorizacoes.php?pagina=<?= $pagina + 1 ?>')">
                            Próxima
                        </a>

                    </li>

                <?php } ?>

            </ul>

        </nav>

        <!-- Prévia Autorização -->

        <div class="modal fade" id="previaAutorizacao" tabindex="-1">

            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            Visualizar autorização
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <div id="conteudoAutorizacao"></div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-primary px-5" onclick="imprimirAutorizacao()">

                            <i class="bi bi-printer me-2"></i>
                            Imprimir

                        </button>

                    </div>

                </div>

            </div>

        </div>

        <!-- MODAL EDITAR AUTORIZAÇÃO -->
        <div class="modal fade" id="editarAutorizacao" tabindex="-1">

            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content border-0 shadow-sm">

                    <form method="POST" action="atualizarAutorizacao.php">

                        <input type="hidden" id="idAutorizacao" name="idAutorizacao">

                        <div class="modal-header border-0 pb-0">

                            <h4 class="fw-bold">
                                Editar autorização
                            </h4>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>

                        </div>

                        <div class="modal-body">

                            <?php
                            $alunosEditar = mysqli_query($conection, "
                        SELECT id,nome
                        FROM alunos
                        ORDER BY nome
                    ");
                            ?>

                            <div class="row">

                                <!-- ALUNO -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Aluno <span class="text-danger">*</span>
                                    </label>

                                    <select class="form-select" id="alunoEditar" name="alunoEditar" required>

                                        <option value="">
                                            Selecione o aluno
                                        </option>

                                        <?php while ($aluno = mysqli_fetch_assoc($alunosEditar)) { ?>

                                            <option value="<?= $aluno['id'] ?>">
                                                <?= $aluno['nome'] ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                                <!-- TIPO -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Tipo <span class="text-danger">*</span>
                                    </label>

                                    <select class="form-select" id="tipoEditar" name="tipoEditar"
                                        onchange="mostrarOutrosEditar(this.value); controlarHora(this.value,'divHoraEditar')"
                                        required>

                                        <?php foreach ($status as $item) { ?>

                                            <option value="<?= $item['id'] ?>">
                                                <?= $item['nome'] ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                            <div class="row">

                                <!-- HORA -->
                                <div class="col-md-6 mb-3" id="divHoraEditar">

                                    <label class="form-label fw-semibold">
                                        Hora <span class="text-danger">*</span>
                                    </label>

                                    <input type="time" class="form-control" id="horaEditar" name="horaEditar" required>

                                </div>

                                <!-- DATA -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Data de vigência <span class="text-danger">*</span>
                                    </label>

                                    <input type="date" class="form-control" id="dataVigenciaEditar"
                                        name="dataVigenciaEditar" required>

                                </div>

                            </div>

                            <!-- OUTROS -->
                            <div class="mb-3" id="divOutrosEditar" style="display:none;">

                                <label class="form-label fw-semibold">
                                    Descreva a autorização
                                </label>

                                <input type="text" class="form-control" id="outrosEditar" name="outrosEditar">

                            </div>

                            <!-- OBSERVAÇÃO -->
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Observações
                                </label>

                                <textarea class="form-control" id="descricaoEditar" name="descricaoEditar" rows="4"
                                    placeholder="Informe observações adicionais..."></textarea>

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

        <!-- MODAL CADASTRAR AUTORIZAÇÃO -->
        <div class="modal fade" id="cadastrarAutorizacao" tabindex="-1">

            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content border-0 shadow-sm">

                    <form method="POST" action="cadastroAutorizacao.php">

                        <div class="modal-header border-0 pb-0">

                            <h4 class="fw-bold">
                                Cadastrar autorização
                            </h4>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>

                        </div>

                        <div class="modal-body">

                            <?php
                            $alunos = mysqli_query($conection, "
                        SELECT id,nome
                        FROM alunos
                        ORDER BY nome
                    ");
                            ?>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Aluno <span class="text-danger">*</span>
                                    </label>

                                    <select class="form-select" id="aluno" name="aluno" required>

                                        <option value="">
                                            Pesquisar aluno...
                                        </option>

                                        <?php while ($aluno = mysqli_fetch_assoc($alunos)) { ?>

                                            <option value="<?= $aluno['id'] ?>">
                                                <?= htmlspecialchars($aluno['nome']) ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                                <!-- TIPO -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Tipo <span class="text-danger">*</span>
                                    </label>

                                    <select class="form-select" id="tipoAutorizacao" name="tipoAutorizacao"
                                        onchange="mostrarOutros(this.value); controlarHora(this.value,'divHoraCadastro')"
                                        required>

                                        <option value="">
                                            Selecione o tipo
                                        </option>

                                        <?php foreach ($status as $item) { ?>

                                            <option value="<?= $item['id'] ?>">
                                                <?= $item['nome'] ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                            <div class="row">

                                <!-- HORA -->
                                <div class="col-md-6 mb-3" id="divHoraCadastro">

                                    <label class="form-label fw-semibold">
                                        Hora <span class="text-danger">*</span>
                                    </label>

                                    <input type="time" class="form-control" name="hora" required>

                                </div>

                                <!-- DATA -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Data de vigência <span class="text-danger">*</span>
                                    </label>

                                    <input type="date" class="form-control" name="data_vigencia"
                                        value="<?= date('Y-m-d') ?>" required>

                                </div>

                            </div>

                            <!-- OUTROS -->
                            <div class="mb-3" id="divOutros" style="display:none;">

                                <label class="form-label fw-semibold">
                                    Descreva a autorização
                                </label>

                                <input type="text" class="form-control" id="outros" name="outros">

                            </div>

                            <!-- OBSERVAÇÃO -->
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Observações
                                </label>

                                <textarea class="form-control" name="descricao" rows="4"
                                    placeholder="Informe observações adicionais..."></textarea>

                            </div>

                        </div>

                        <div class="modal-footer border-0">

                            <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">

                                Cancelar

                            </button>

                            <button type="submit" class="btn btn-primary flex-fill">

                                Salvar autorização

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>