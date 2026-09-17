<?php

// Exercício 5 - Análise da turma

// Solicita a quantidade de alunos
$quantidadeAlunos = (int) readline("Quantidade de alunos: ");

// Validação
if ($quantidadeAlunos <= 0) {

    echo "A quantidade de alunos deve ser maior que zero." . PHP_EOL;

} else {

    // Inicializa o acumulador das notas
    $somaNotas = 0;

    // Inicializa os contadores
    $aprovados = 0;
    $reprovados = 0;

    // Inicializa maior e menor nota
    $maiorNota = 0;
    $menorNota = 0;

    // Repete de acordo com a quantidade de alunos
    for ($contador = 1; $contador <= $quantidadeAlunos; $contador++) {

        echo PHP_EOL;
        echo "===== ALUNO " . $contador . " =====" . PHP_EOL;

        // Entrada dos dados
        $nome = readline("Nome: ");
        $nota = (float) readline("Nota: ");

        // Acumula a nota
        $somaNotas = $somaNotas + $nota;

        // Verifica se o aluno foi aprovado ou reprovado
        if ($nota >= 7) {

            $aprovados++;

        } else {

            $reprovados++;
        }

        // Na primeira repetição, define maior e menor nota
        if ($contador == 1) {

            $maiorNota = $nota;
            $menorNota = $nota;

        } else {

            // Verifica maior nota
            if ($nota > $maiorNota) {
                $maiorNota = $nota;
            }

            // Verifica menor nota
            if ($nota < $menorNota) {
                $menorNota = $nota;
            }
        }
    }

    // Calcula a média da turma
    $media = $somaNotas / $quantidadeAlunos;

    // Exibe o resultado
    echo PHP_EOL;
    echo "===== RESULTADO DA TURMA =====" . PHP_EOL;
    echo "Média da turma: " . number_format($media, 2, ',', '.') . PHP_EOL;
    echo "Maior nota: " . number_format($maiorNota, 2, ',', '.') . PHP_EOL;
    echo "Menor nota: " . number_format($menorNota, 2, ',', '.') . PHP_EOL;
    echo "Aprovados: " . $aprovados . PHP_EOL;
    echo "Reprovados: " . $reprovados . PHP_EOL;
}