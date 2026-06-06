<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .form-control {
            height: 48px;
            border-radius: 8px;
            padding-left: 42px;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .input-group-custom {
            position: relative;
        }

        .btn-primary {
            border-radius: 8px;
            height: 48px;
        }

        .forgot-link {
            font-size: 14px;
            color: #6c757d;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .forgot-link:hover {
            color: #0d6efd;
        }

        img {
            border-radius: 10px;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="login-card text-center">

        <form method="POST" action="valida_login.php">

            <img src="imagens/logo_escola.png" width="90" height="90" class="mb-3">

            <h4 class="fw-bold mb-4">Acesso ao Sistema</h4>

            <!-- USUÁRIO -->
            <div class="mb-3 input-group-custom">

                <i class="bi bi-person input-icon"></i>

                <input type="text" class="form-control" name="nome_usuario" placeholder="Usuário" required>

            </div>

            <!-- SENHA -->
            <div class="mb-3 input-group-custom">

                <i class="bi bi-lock input-icon"></i>

                <input type="password" class="form-control" id="senha" name="senha" placeholder="Senha" required>

                <i class="bi bi-eye-fill" id="toggleSenha" style="
                    position: absolute;
                    top: 50%;
                    right: 12px;
                    transform: translateY(-50%);
                    cursor: pointer;
                    color: #6c757d;
                "></i>

            </div>

            <!-- BOTÃO -->
            <button class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Entrar
            </button>

            <!-- ESQUECI SENHA -->
            <div class="mt-3">

                <a href="esqueceuSenha.php" class="forgot-link">
                    <i class="bi bi-question-circle"></i>
                    Esqueci minha senha
                </a>

            </div>

            <hr class="my-3">

            <!-- ALERTAS -->
            <?php
            if (isset($_GET["erro"])) {
                echo '<div class="alert alert-danger" id="sumir">Usuário ou senha incorretos!</div>';
            }

            if (isset($_GET["acessoDireto"])) {
                echo '<div class="alert alert-danger" id="sumir">Você precisa fazer login!</div>';
            }

            if (isset($_GET["senhaEnviada"])) {
                echo '<div class="alert alert-success" id="sumir">Email enviado com sucesso!</div>';
            }

            if (isset($_GET["erroEnviarEmail"])) {
                echo '<div class="alert alert-danger" id="sumir">Erro ao enviar email!</div>';
            }

            if (isset($_GET["emailNaoEncontrado"])) {
                echo '<div class="alert alert-danger" id="sumir">Email não encontrado!</div>';
            }

            if (isset($_GET["erroCatch"])) {
                echo '<div class="alert alert-danger" id="sumir">' . $_GET["erroCatch"] . '</div>';
            }

            if (isset($_GET["erroIp"])) {
                echo '<div class="alert alert-danger" id="sumir"> IP não autorizado!</div>';
            }

            ?>

            <p class="text-muted mt-3">&copy; <span id="ano"></span></p>

        </form>

    </div>

    <script>
        document.getElementById("ano").innerHTML = new Date().getFullYear();

        const senha = document.getElementById("senha");
        const toggleSenha = document.getElementById("toggleSenha");

        toggleSenha.addEventListener("click", () => {

            if (senha.type === "password") {
                senha.type = "text";
                toggleSenha.classList.replace("bi-eye-fill", "bi-eye-slash-fill");
            } else {
                senha.type = "password";
                toggleSenha.classList.replace("bi-eye-slash-fill", "bi-eye-fill");
            }

        });

        let sumir = document.getElementById("sumir");

        if (sumir) {

            setTimeout(() => {

                sumir.style.display = "none";

            }, 5000);

        }
    </script>

</body>

</html>