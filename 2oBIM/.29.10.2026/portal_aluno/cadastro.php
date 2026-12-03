<?php
// 04: recupera a sessão.
session_start();
$nome = "";
$email = "";
$idade = "";
$mensagem = "";

// 05: recupera e remove a mensagem temporária.
$mensagem = $_SESSION["erro"] ?? "";
unset($_SESSION["erro"]);
// 06: recupera os dados da tentativa anterior e limpa a sessão.
if (isset($_SESSION["dados_anteriores"])) {
    $nome = $_SESSION["dados_anteriores"]["nome"];
    $email = $_SESSION["dados_anteriores"]["email"];
    $idade = $_SESSION["dados_anteriores"]["idade"];
    unset($_SESSION["dados_anteriores"]);
}

include __DIR__ . "/includes/cabecalho.php";
?>
<h2>Cadastro de aluno</h2>
<?php if ($mensagem !== ""): ?>
    <p><?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="POST" action="processar_cadastro.php">
    <label for="nome">Nome:</label>
    <input id="nome" name="nome" type="text" value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>
    <label for="email">E-mail:</label>
    <input id="email" name="email" type="text" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>
    <label for="idade">Idade:</label>
    <input id="idade" name="idade" type="number" step="any" value="<?= htmlspecialchars((string) $idade, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>
    <button type="submit">Salvar cadastro</button>
</form>
<p><a href="index.php">Voltar</a></p>
<?php
include __DIR__ . "/includes/rodape.php";
?>
