<?php
session_start();

// CONSTANTES DE LOGIN
define("ADMIN_USER", "admin");
define("ADMIN_PASS", "admin123");

define("ALUNO_USER", "aluno");
define("ALUNO_PASS", "aluno123");

// Funções
function calcularMedia($notas) {
    return array_sum($notas) / count($notas);
}

function situacaoFrequencia($frequencia) {
    return $frequencia >= 75 ? "Presente" : "Faltoso";
}

function statusFinal($media, $frequencia) {
    return ($media >= 7 && $frequencia >= 75) ? "Aprovado" : "Reprovado";
}

// Variáveis de controle
$erro = "";
$logado = false;
$tipoUsuario = "";
$turma = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // LOGIN
    if (isset($_POST["login"])) {
        $usuario = trim($_POST["usuario"]);
        $senha = trim($_POST["senha"]);

        if (empty($usuario) || empty($senha)) {
            $erro = "Preencha todos os campos!";
        } elseif ($usuario === ADMIN_USER && $senha === ADMIN_PASS) {
            $_SESSION["logado"] = true;
            $_SESSION["tipo"] = "admin";
            $logado = true;
            $tipoUsuario = "admin";
        } elseif ($usuario === ALUNO_USER && $senha === ALUNO_PASS) {
            $_SESSION["logado"] = true;
            $_SESSION["tipo"] = "aluno";
            $logado = true;
            $tipoUsuario = "aluno";
        } else {
            $erro = "Usuário ou senha inválidos!";
        }
    }

    // FORM ESCOLA E ALUNOS
    if (isset($_POST["escola"])) {
        $nomeEscola = $_POST["nome_escola"];
        $turma = $_POST["turma"];

        $_SESSION["nome_escola"] = $nomeEscola;
        $_SESSION["turma"] = $turma;
    }
}

// Se estiver logado e tiver dados salvos
if (isset($_SESSION["logado"])) {
    $logado = true;
    $tipoUsuario = $_SESSION["tipo"];
    if (isset($_SESSION["turma"])) {
        $turma = $_SESSION["turma"];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema Escolar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f7;
            padding: 20px;
        }
        .container {
            background: white;
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
        }
        h2 {
            text-align: center;
        }
        input, select {
            padding: 8px;
            width: 100%;
            margin-bottom: 10px;
        }
        .erro {
            color: red;
            margin-bottom: 15px;
        }
        .btn {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #2563eb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        .aprovado { color: green; }
        .reprovado { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Sistema Escolar</h2>

        <?php if (!$logado): ?>
            <?php if ($erro): ?><div class="erro"><?= $erro ?></div><?php endif; ?>
            <form method="POST">
                <input type="text" name="usuario" placeholder="Usuário">
                <input type="password" name="senha" placeholder="Senha">
                <input type="submit" name="login" class="btn" value="Entrar">
            </form>
        <?php elseif ($tipoUsuario === "admin" && empty($turma)): ?>
            <form method="POST">
                <input type="text" name="nome_escola" placeholder="Nome da escola" required><br><br>

                <h3>Turma:</h3>
                <?php for ($i = 1; $i <= 3; $i++): ?>
                    <fieldset>
                        <legend>Aluno <?= $i ?></legend>
                        <input type="text" name="turma[<?= $i ?>][nome]" placeholder="Nome do aluno" required><br>
                        <input type="number" name="turma[<?= $i ?>][nota1]" placeholder="Nota 1" required step="0.1" min="0" max="10">
                        <input type="number" name="turma[<?= $i ?>][nota2]" placeholder="Nota 2" required step="0.1" min="0" max="10">
                        <input type="number" name="turma[<?= $i ?>][nota3]" placeholder="Nota 3" required step="0.1" min="0" max="10">
                        <input type="number" name="turma[<?= $i ?>][frequencia]" placeholder="% Frequência" required min="0" max="100">
                    </fieldset><br>
                <?php endfor; ?>
                <input type="submit" name="escola" class="btn" value="Salvar Turma">
            </form>
        <?php else: ?>
            <h3>Relatório da Escola: <?= $_SESSION["nome_escola"] ?? '' ?></h3>
            <table>
                <tr>
                    <th>Aluno</th>
                    <th>Notas</th>
                    <th>Média</th>
                    <th>Frequência</th>
                    <th>Situação</th>
                </tr>
                <?php foreach ($turma as $aluno): 
                    $notas = [
                        floatval($aluno["nota1"]),
                        floatval($aluno["nota2"]),
                        floatval($aluno["nota3"]),
                    ];
                    $media = calcularMedia($notas);
                    $frequencia = floatval($aluno["frequencia"]);
                    $situacaoFreq = situacaoFrequencia($frequencia);
                    $status = statusFinal($media, $frequencia);
                ?>
                <tr>
                    <td><?= $aluno["nome"] ?></td>
                    <td><?= implode(", ", $notas) ?></td>
                    <td><?= number_format($media, 2) ?></td>
                    <td><?= $frequencia ?>% (<?= $situacaoFreq ?>)</td>
                    <td class="<?= strtolower($status) ?>"><?= $status ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <br>
            <form method="post" action="">
                <input type="submit" name="logout" class="btn" value="Sair">
            </form>
        <?php endif; ?>
    </div>

    <?php
    if (isset($_POST["logout"])) {
        session_destroy();
        header("Location: index.php");
        exit;
    }
    ?>
</body>
</html>