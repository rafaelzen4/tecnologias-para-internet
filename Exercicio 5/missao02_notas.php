<?php
// Função para cadastrar 5 notas usando for + readline
function cadastrarNotas() {
    $notas = [];
    for ($i = 1; $i <= 5; $i++) {
        $nota = (float) readline("Digite a nota $i: ");
        $notas[] = $nota;
    }
    return $notas;
}

// Função para listar todas as notas usando foreach
function listarNotas($notas) {
    echo PHP_EOL . "===== NOTAS CADASTRADAS =====" . PHP_EOL;
    foreach ($notas as $nota) {
        echo "- $nota" . PHP_EOL;
    }
}

// Função para calcular a média usando foreach (soma + divide pela quantidade)
function calcularMedia($notas) {
    $soma = 0;
    foreach ($notas as $nota) {
        $soma = $soma + $nota;
    }
    $media = $soma / count($notas);
    return $media;
}

// Função para mostrar a situação da turma com base na média
function mostrarSituacao($media) {
    if ($media >= 7) {
        echo "Situação: Bom desempenho" . PHP_EOL;
    } else {
        echo "Situação: Turma precisa melhorar" . PHP_EOL;
    }
}

// ===== Programa principal =====
$notas = cadastrarNotas();
listarNotas($notas);

$soma = array_sum($notas);
$media = calcularMedia($notas);
$quantidade = count($notas);

echo PHP_EOL . "Soma das notas: $soma" . PHP_EOL;
echo "Média da turma: " . number_format($media, 2, ',', '.') . PHP_EOL;
echo "Quantidade de notas cadastradas: $quantidade" . PHP_EOL;
mostrarSituacao($media);