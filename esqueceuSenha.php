<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f1f3f5, #dee2e6);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-login {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            padding-left: 40px;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .input-group-custom {
            position: relative;
        }

        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="card-login text-center">

        <img src="imagens/logo_escola.png" width="80" class="mb-3">

        <h4 class="mb-4 fw-bold">Recuperação de senha</h4>

        <form method="post" action="recuperacao.php">

            <!-- EMAIL -->
            <div class="mb-3 input-group-custom">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input type="email" class="form-control" name="emailRecupera" id="emailRecupera"
                    placeholder="Digite seu e-mail" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-send-fill"></i> Enviar
            </button>

        </form>

        <div class="mt-3">

            <?php if (isset($_GET['erro'])) { ?>
                <div class="alert alert-danger py-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Email inválido!
                </div>
            <?php } ?>

            <?php if (isset($_GET['emailRec']) && $_GET['emailRec'] == 1) { ?>
                <div class="alert alert-danger py-2">
                    <i class="bi bi-x-circle-fill"></i>
                    Erro ao enviar email!
                </div>
            <?php } ?>

        </div>

        <a href="index.php" class="d-block mt-3 text-secondary">
            <i class="bi bi-arrow-left"></i> Voltar para o login
        </a>

    </div>

</body>

</html>