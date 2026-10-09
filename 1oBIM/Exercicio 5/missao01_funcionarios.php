<?php
// Array vazio que vai armazenar os nomes dos funcionários
$funcionarios = [];

// Função para cadastrar 5 funcionários usando for + readline
function cadastrarFuncionarios() {
    $lista = [];
    for ($i = 1; $i <= 5; $i++) {
        $nome = readline("Digite o nome do funcionário $i: ");
        $lista[] = $nome; // adiciona o nome ao final do array
    }
    return $lista;
}

// Função para listar todos os funcionários usando foreach
function listarFuncionarios($funcionarios) {
    echo PHP_EOL . "===== LISTA DE FUNCIONÁRIOS =====" . PHP_EOL;
    foreach ($funcionarios as $nome) {
        echo "- $nome" . PHP_EOL;
    }
}

// Função para contar quantos funcionários foram cadastrados
function contarFuncionarios($funcionarios) {
    return count($funcionarios);
}

// ===== Programa principal =====
$funcionarios = cadastrarFuncionarios();
listarFuncionarios($funcionarios);
$total = contarFuncionarios($funcionarios);
echo PHP_EOL . "Total de funcionários cadastrados: $total" . PHP_EOL;