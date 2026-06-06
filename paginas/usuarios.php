<?php
include("../conexao.php");

$limite = 10;

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

$inicio = ($pagina - 1) * $limite;
?>

<div class="card shadow-sm border-0">

    <!-- HEADER -->
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">

        <div>
            <h3 class="fw-bold mb-0">
                Usuários
            </h3>

            <small class="text-muted">
                Gerencie os usuários do sistema
            </small>
        </div>

        <div class="d-flex gap-2 align-items-center">

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cadastrarUsuario">

                <i class="bi bi-plus-lg"></i>
                Cadastrar usuário

            </button>

            <input type="text" id="pesquisarUsuario" class="form-control" placeholder="Pesquisar" style="width: 170px;">

        </div>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ip</th>
                    <th>Administrador</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>

            <tbody id="tabelaUsuarios">

                <?php
                $dados = mysqli_query(
                    $conection,
                    "SELECT * FROM usuarios
                        ORDER BY nome
                        LIMIT $inicio, $limite"
                );

                while ($resultado = mysqli_fetch_assoc($dados)) {
                ?>

                    <tr>

                        <td><?= $resultado["nome"] ?></td>
                        <td><?= $resultado["email"] ?></td>
                        <td><?= $resultado["ip"] ?></td>
                        <td>
                            <?= ($resultado["permissao_administrador"] == 1 ? "Sim" : "Não") ?>
                        </td>

                        <td class="text-end">

                            <div class="d-flex justify-content-end align-items-center">

                                <!-- DELETE -->
                                <a class="text-danger me-3 link-excluir"
                                    href="deletarUsuario.php?id=<?= $resultado['id'] ?>">

                                    <i class="bi bi-trash3 deletar"></i>

                                </a>

                                <!-- EDIT -->
                                <a class="text-primary link-editar" href="#" data-bs-toggle="modal"
                                    data-bs-target="#editarUsuario" data-id="<?= $resultado['id'] ?>"
                                    data-nome="<?= $resultado['nome'] ?>"
                                    data-nome-usuario="<?= $resultado['nome_usuario'] ?>"
                                    data-email="<?= $resultado['email'] ?>" data-ip="<?= $resultado['ip'] ?>"
                                    data-admin="<?= $resultado['permissao_administrador'] ?>">

                                    <i class="bi bi-pencil editar"></i>

                                </a>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

        <?php

        $totalRegistros = mysqli_fetch_assoc(
            mysqli_query(
                $conection,
                "SELECT COUNT(*) AS total FROM usuarios"
            )
        );

        $totalPaginas = ceil($totalRegistros['total'] / $limite);

        ?>

        <nav class="mt-3">

            <ul class="pagination justify-content-center">

                <?php if ($pagina > 1) { ?>

                    <li class="page-item">

                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/usuarios.php?pagina=<?= $pagina - 1 ?>')">
                            Anterior
                        </a>

                    </li>

                <?php } ?>

                <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>

                    <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">

                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/usuarios.php?pagina=<?= $i ?>')">
                            <?= $i ?>
                        </a>

                    </li>

                <?php } ?>

                <?php if ($pagina < $totalPaginas) { ?>

                    <li class="page-item">

                        <a class="page-link" href="javascript:void(0)"
                            onclick="carregarPagina('paginas/usuarios.php?pagina=<?= $pagina + 1 ?>')">
                            Próxima
                        </a>

                    </li>

                <?php } ?>

            </ul>

        </nav>


    </div>
</div>


<!-- MODAL EDITAR USUÁRIO -->
<div class="modal fade" id="editarUsuario" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-sm">

            <form method="POST" action="atualizarUsuario.php">

                <div class="modal-header border-0 pb-0">

                    <h4 class="fw-bold">
                        Editar usuário
                    </h4>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <input type="hidden" id="idUsuario" name="idUsuario">

                    <div class="row">

                        <!-- NOME -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nome</label>
                            <input type="text" class="form-control" id="editarNome" name="nome" maxlength="150"
                                required>
                        </div>

                        <!-- USUÁRIO -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Usuário</label>
                            <input type="text" class="form-control" id="editarNomeUsuario" name="nomeUsuario"
                                maxlength="20" required>
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="editarEmailUsuario" name="emailUsuario"
                                maxlength="50" required>
                        </div>

                        <!-- IP -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">IP</label>
                            <input type="text" class="form-control" id="editarIpUsuario" name="ipUsuario" maxlength="15"
                                required>
                        </div>

                        <!-- SENHA -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">Nova senha</label>
                            <input type="password" class="form-control" id="editarSenhaUsuario" name="senhaUsuario"
                                maxlength="20">
                        </div>

                        <!-- ADMIN -->
                        <div class="col-md-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="editarPermissaoAdmin"
                                    name="permissaoAdmin">
                                <label class="form-check-label">
                                    Permissão de Administrador
                                </label>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer border-0">

                    <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
                        Fechar
                    </button>

                    <button type="submit" class="btn btn-primary flex-fill">
                        Salvar alterações
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- MODAL CADASTRAR USUÁRIO -->
<div class="modal fade" id="cadastrarUsuario" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-sm">

            <form method="POST" action="cadastroUsuario.php">

                <div class="modal-header border-0 pb-0">

                    <h4 class="fw-bold">
                        Cadastrar usuário
                    </h4>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <!-- NOME -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nome</label>
                            <input type="text" class="form-control" name="nome" maxlength="150" required>
                        </div>

                        <!-- USUÁRIO -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Usuário</label>
                            <input type="text" class="form-control" name="nomeUsuario" maxlength="20" required>
                        </div>

                        <!-- SENHA -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Senha</label>
                            <input type="password" class="form-control" name="senhaUsuario" maxlength="20" required>
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" name="emailUsuario" maxlength="50" required>
                        </div>

                        <!-- IP -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">IP</label>
                            <input type="text" class="form-control" name="ipUsuario" maxlength="15" required>
                        </div>

                        <!-- ADMIN -->
                        <div class="col-md-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" name="permissaoAdmin">
                                <label class="form-check-label">
                                    Permissão de Administrador
                                </label>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer border-0">

                    <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
                        Fechar
                    </button>

                    <button type="submit" class="btn btn-primary flex-fill">
                        Salvar usuário
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>