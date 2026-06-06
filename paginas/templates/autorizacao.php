<?php
$autorizacao = [
    "aluno" => "Charlys",
    "turma" => "Desenvolvimento de Sistemas - 3º Ano",
    "tipo" => "Saída com retorno",
    "hora" => "00:00:00",
    "observacao" => "ghgg",
    "validade" => "15/06/2026"
];
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Autorização</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", sans-serif;
    }

    body {
        background: #f5f7fb;
        padding: 20px;
    }

    .autorizacao {
        max-width: 850px;
        margin: auto;
        background: #fff;
        border: 1px solid #d9dee8;
        border-radius: 8px;
        padding: 35px;
    }

    .titulo {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 20px;
    }

    .alerta {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #fff8e7;
        border: 1px solid #f4c542;
        border-radius: 8px;
        padding: 18px;
        margin-bottom: 40px;
    }

    .alerta i {
        font-size: 48px;
        color: #f59e0b;
    }

    .alerta-texto {
        font-size: 18px;
        color: #374151;
        line-height: 1.5;
    }

    .alerta-texto strong {
        color: #ea580c;
    }

    .info {
        margin-bottom: 25px;
    }

    .linha {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    .linha i {
        color: #2563eb;
        font-size: 32px;
        width: 55px;
    }

    .label {
        font-size: 18px;
        font-weight: 700;
        color: #111827;
        min-width: 120px;
    }

    .valor {
        font-size: 18px;
        color: #374151;
    }

    .assinatura {
        margin-top: 60px;
        text-align: center;
    }

    .linha-assinatura {
        width: 220px;
        margin: auto;
        border-top: 1px solid #666;
        margin-bottom: 10px;
    }

    .assinatura span {
        font-size: 16px;
        color: #374151;
    }

    @media print {

        body {
            background: #fff;
            padding: 0;
        }

        .autorizacao {
            border: none;
            max-width: 100%;
        }
    }
    </style>
</head>

<body>

    <div class="autorizacao">

        <div class="titulo">
            AUTORIZAÇÃO
        </div>

        <div class="alerta">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <div class="alerta-texto">
                Atenção: esta autorização possui validade até
                <strong><?= $autorizacao['validade'] ?></strong>.
                <br>
                Após esse período, não poderá ser utilizada.
            </div>

        </div>

        <div class="info">

            <div class="linha">
                <i class="bi bi-person"></i>

                <div class="label">ALUNO:</div>

                <div class="valor">
                    <?= htmlspecialchars($autorizacao['aluno']) ?>
                </div>
            </div>

            <div class="linha">
                <i class="bi bi-mortarboard"></i>

                <div class="label">TURMA:</div>

                <div class="valor">
                    <?= htmlspecialchars($autorizacao['turma']) ?>
                </div>
            </div>

            <div class="linha">
                <i class="bi bi-arrow-left-right"></i>

                <div class="label">TIPO:</div>

                <div class="valor">
                    <?= htmlspecialchars($autorizacao['tipo']) ?>
                </div>
            </div>

            <div class="linha">
                <i class="bi bi-clock"></i>

                <div class="label">HORA:</div>

                <div class="valor">
                    <?= htmlspecialchars($autorizacao['hora']) ?>
                </div>
            </div>

            <div class="linha">
                <i class="bi bi-chat"></i>

                <div class="label">OBS:</div>

                <div class="valor">
                    <?= nl2br(htmlspecialchars($autorizacao['observacao'])) ?>
                </div>
            </div>

        </div>

        <div class="assinatura">

            <div class="linha-assinatura"></div>

            <span>NÚCLEO GESTOR</span>

        </div>

    </div>

</body>

</html>