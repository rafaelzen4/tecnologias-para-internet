<?php

// MISSÃO 2 - SITUAÇÃO ACADÊMICA

// Entrada de dados
$nome = readline("Digite o nome do aluno: ");
$nota1 = (float) readline("Digite a primeira nota: ");
$nota2 = (float) readline("Digite a segunda nota: ");
$frequencia = (float) readline("Digite a frequência (%): ");

// Validação das notas e da frequência
if (
    $nota1 < 0 || $nota1 > 10 ||
    $nota2 < 0 || $nota2 > 10 ||
    $frequencia < 0 || $frequencia > 100
) {
    echo PHP_EOL;
    echo "ERRO: Os dados informados são inválidos." . PHP_EOL;
    echo "As notas devem estar entre 0 e 10." . PHP_EOL;
    echo "A frequência deve estar entre 0 e 100." . PHP_EOL;
} else {

    // Cálculo da média
    $media = ($nota1 + $nota2) / 2;

    // Verificação da situação acadêmica
    if ($frequencia < 75) {
        $situacao = "REPROVADO POR FREQUÊNCIA";
    } elseif ($media >= 7) {
        $situacao = "APROVADO";
    } elseif ($media >= 4) {
        $situacao = "RECUPERAÇÃO";
    } else {
        $situacao = "REPROVADO POR NOTA";
    }

    // Resultado
    echo PHP_EOL;
    echo "===== SITUAÇÃO ACADÊMICA =====" . PHP_EOL;
    echo "Aluno: " . $nome . PHP_EOL;
    echo "Nota 1: " . number_format($nota1, 2, ',', '.') . PHP_EOL;
    echo "Nota 2: " . number_format($nota2, 2, ',', '.') . PHP_EOL;
    echo "Média: " . number_format($media, 2, ',', '.') . PHP_EOL;
    echo "Frequência: " . number_format($frequencia, 2, ',', '.') . "%" . PHP_EOL;
    echo "Situação: " . $situacao . PHP_EOL;
}