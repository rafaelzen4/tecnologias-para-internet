<?php

// MISSÃO 1 - CLASSIFICAÇÃO ETÁRIA

// Entrada de dados
$nome = readline("Digite o nome da pessoa: ");
$idade = (int) readline("Digite a idade: ");

// Classificação da idade
if ($idade <= 0) {
    $classificacao = "IDADE INVÁLIDA";
} elseif ($idade < 12) {
    $classificacao = "CRIANÇA";
} elseif ($idade <= 17) {
    $classificacao = "ADOLESCENTE";
} elseif ($idade <= 59) {
    $classificacao = "ADULTO";
} else {
    $classificacao = "IDOSO";
}

// Resultado
echo PHP_EOL;
echo "===== CLASSIFICAÇÃO ETÁRIA =====" . PHP_EOL;
echo "Nome: " . $nome . PHP_EOL;
echo "Idade: " . $idade . PHP_EOL;
echo "Classificação: " . $classificacao . PHP_EOL;