<?php
// 09: recupera a sessão.
session_start();
// 10: importa as funções somente uma vez.
require_once __DIR__ . "/includes/funcoes.php";

// 11: impede acesso direto ao processamento.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.php");
    exit;
}

// 12: recebe e valida os campos com filter_input.
$nomeBruto = filter_input(INPUT_POST, "nome");
$nome = limparTexto(is_string($nomeBruto) ? $nomeBruto : "");
$email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
$idade = filter_input(INPUT_POST, "idade", FILTER_VALIDATE_INT);

// 13: verifica os campos na ordem solicitada.
$erro = "";
if ($nome === "") {
    $erro = "O nome é obrigatório.";
} elseif ($email === false || $email === null) {
    $erro = "Informe um e-mail válido.";
} elseif ($idade === false || $idade === null || $idade <= 0) {
    $erro = "Informe uma idade inteira maior que zero.";
}

// 14: salva o erro e os valores originais antes de redirecionar.
if ($erro !== "") {
    $_SESSION["erro"] = $erro;
    $_SESSION["dados_anteriores"] = [
        "nome" => is_string($_POST["nome"] ?? null) ? $_POST["nome"] : "",
        "email" => is_string($_POST["email"] ?? null) ? $_POST["email"] : "",
        "idade" => is_string($_POST["idade"] ?? null) ? $_POST["idade"] : ""
    ];
    header("Location: cadastro.php");
    exit;
}

// 15: guarda o aluno e prepara a confirmação temporária.
$_SESSION["aluno"] = [
    "nome" => $nome,
    "email" => $email,
    "idade" => $idade
];
$_SESSION["mensagem"] = "Cadastro realizado com sucesso!";
header("Location: resultado.php");
exit;
