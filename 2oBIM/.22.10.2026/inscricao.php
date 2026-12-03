<?php
// Missão 2: inicialização das variáveis.
$nome = '';
$email = '';
$idade = '';
$cidade = '';
$curso = '';
$mensagem = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe os dados e remove os espaços das extremidades.
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $idade = trim($_POST['idade'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $curso = trim($_POST['curso'] ?? '');

    // Missão 3: validações na ordem solicitada.
    if ($nome === '') {
        $mensagem = 'O nome é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = 'Informe um e-mail válido.';
    } elseif (filter_var($idade, FILTER_VALIDATE_INT) === false || $idade < 16) {
        $mensagem = 'A idade mínima é 16 anos.';
    } elseif ($cidade === '') {
        $mensagem = 'Informe a cidade.';
    } elseif (!in_array($curso, ['Desenvolvimento Web', 'Banco de Dados', 'Inteligência Artificial'], true)) {
        $mensagem = 'Selecione um curso.';
    } else {
        $mensagem = 'Inscrição realizada com sucesso!';
        $sucesso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição — Workshop EventTech</title>
</head>
<body>
    <h1>Inscrição — Workshop EventTech</h1>

    <!-- Missões 1 e 5: formulário e preservação dos dados. -->
    <form method="POST" action="inscricao.php">
        <p>
            <label for="nome">Nome completo:</label><br>
            <input type="text" id="nome" name="nome"
                value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <label for="email">E-mail:</label><br>
            <input type="text" id="email" name="email"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <label for="idade">Idade:</label><br>
            <input type="number" id="idade" name="idade"
                value="<?= htmlspecialchars($idade, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <label for="cidade">Cidade:</label><br>
            <input type="text" id="cidade" name="cidade"
                value="<?= htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <label for="curso">Curso desejado:</label><br>
            <select id="curso" name="curso">
                <option value="">Selecione um curso</option>
                <option value="Desenvolvimento Web"
                    <?= $curso === 'Desenvolvimento Web' ? 'selected' : '' ?>>
                    Desenvolvimento Web
                </option>
                <option value="Banco de Dados"
                    <?= $curso === 'Banco de Dados' ? 'selected' : '' ?>>
                    Banco de Dados
                </option>
                <option value="Inteligência Artificial"
                    <?= $curso === 'Inteligência Artificial' ? 'selected' : '' ?>>
                    Inteligência Artificial
                </option>
            </select>
        </p>
        <button type="submit">Inscrever-se</button>
    </form>

    <!-- Missão 4: exibição segura das mensagens e dos dados. -->
    <?php if ($mensagem !== ''): ?>
        <p style="color: <?= $sucesso ? 'green' : 'red' ?>;">
            <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <h2>Dados do participante</h2>
        <p>Nome: <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Cidade: <?= htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Curso: <?= htmlspecialchars($curso, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>
</html>
