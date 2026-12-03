<?php
$nome = $categoria = $preco = $quantidade = '';
$erros = [];
$mensagem = '';

// Garante que cada campo recebido seja um texto, não um array.
function receberCampo($campo)
{
    $valor = $_POST[$campo] ?? '';
    return is_string($valor) ? $valor : '';
}

// Protege valores exibidos no HTML.
function escapar($valor)
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mantém os valores originais para preencher o formulário novamente.
    $nome = receberCampo('nome');
    $categoria = receberCampo('categoria');
    $preco = receberCampo('preco');
    $quantidade = receberCampo('quantidade');

    // Trata os dados antes das validações.
    $nomeLimpo = trim($nome);
    $categoriaLimpa = trim($categoria);
    $precoNormalizado = str_replace(',', '.', trim($preco));
    $quantidadeInteira = filter_var(trim($quantidade), FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 2147483647]
    ]);

    // Valida todos os campos para mostrar todos os erros de uma vez.
    if ($nomeLimpo === '') {
        $erros[] = 'O nome do produto é obrigatório.';
    } elseif (!preg_match('/\A.{1,150}\z/us', $nomeLimpo)) {
        $erros[] = 'Informe um nome válido de até 150 caracteres.';
    }

    if ($categoriaLimpa === '') {
        $erros[] = 'A categoria é obrigatória.';
    } elseif (!preg_match('/\A.{1,150}\z/us', $categoriaLimpa)) {
        $erros[] = 'Informe uma categoria válida de até 150 caracteres.';
    }

    // DECIMAL(10,2): até 8 dígitos inteiros e 2 casas decimais.
    // A comparação com zero só ocorre quando o formato é válido.
    if (!preg_match('/\A[0-9]{1,8}(\.[0-9]{1,2})?\z/', $precoNormalizado)
        || $precoNormalizado <= 0) {
        $erros[] = 'Informe um preço maior que zero, com até duas casas decimais e oito dígitos inteiros.';
    }

    // Zero é válido. Por isso, usamos === false, não !$quantidadeInteira.
    if ($quantidadeInteira === false) {
        $erros[] = 'Informe uma quantidade inteira entre 0 e 2147483647.';
    }

    // Somente dados válidos chegam à conexão e ao INSERT.
    if (empty($erros)) {
        try {
            require_once __DIR__ . '/conexao.php';
            $pdo = conectarBanco();

            $sql = 'INSERT INTO produtos (nome, categoria, preco, quantidade)
                    VALUES (:nome, :categoria, :preco, :quantidade)';

            // PREPARE: prepara a instrução SQL.
            $stmt = $pdo->prepare($sql);

            // BIND: associa os valores aos parâmetros nomeados.
            $stmt->bindValue(':nome', $nomeLimpo, PDO::PARAM_STR);
            $stmt->bindValue(':categoria', $categoriaLimpa, PDO::PARAM_STR);
            $stmt->bindValue(':preco', $precoNormalizado, PDO::PARAM_STR);
            $stmt->bindValue(':quantidade', $quantidadeInteira, PDO::PARAM_INT);

            // EXECUTE: executa o INSERT no banco de dados.
            $stmt->execute();

            $mensagem = 'Produto cadastrado com sucesso!';
            $nome = $categoria = $preco = $quantidade = '';
        } catch (PDOException $e) {
            // Registra o erro técnico sem expor detalhes do banco ao usuário.
            error_log($e->getMessage());
            $erros[] = 'Não foi possível cadastrar o produto. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
</head>
<body>
    <h1>Cadastro de Produtos</h1>

    <?php if (!empty($erros)): ?>
        <ul style="color: red;" role="alert">
            <?php foreach ($erros as $erro): ?>
                <li><?= escapar($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($mensagem !== ''): ?>
        <p style="color: green;" role="status"><?= escapar($mensagem) ?></p>
    <?php endif; ?>

    <form method="POST" action="cadastro.php">
        <p>
            <label for="nome">Nome do produto:</label><br>
            <input type="text" id="nome" name="nome" value="<?= escapar($nome) ?>">
        </p>
        <p>
            <label for="categoria">Categoria:</label><br>
            <input type="text" id="categoria" name="categoria" value="<?= escapar($categoria) ?>">
        </p>
        <p>
            <label for="preco">Preço (R$):</label><br>
            <input type="text" inputmode="decimal" id="preco" name="preco"
                   placeholder="250,00" value="<?= escapar($preco) ?>">
        </p>
        <p>
            <label for="quantidade">Quantidade em estoque:</label><br>
            <input type="text" inputmode="numeric" id="quantidade" name="quantidade"
                   value="<?= escapar($quantidade) ?>">
        </p>
        <button type="submit">Cadastrar produto</button>
    </form>
</body>
</html>
