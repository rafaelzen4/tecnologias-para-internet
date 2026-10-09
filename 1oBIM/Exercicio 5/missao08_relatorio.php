<?php
// Função que cadastra 5 alunos com nome e nota
function cadastrarAlunos() {
    $alunos = [];
    for ($i = 1; $i <= 5; $i++) {
        echo PHP_EOL . "--- Aluno $i ---" . PHP_EOL;
        $nome = readline("Nome: ");
        $nota = (float) readline("Nota: ");

        $alunos[] = [
            "nome" => $nome,
            "nota" => $nota
        ];
    }
    return $alunos;
}

// Função que exibe o relatório com nome, nota e situação de cada aluno
function listarAlunos($alunos) {
    echo PHP_EOL . "===== RELATÓRIO =====" . PHP_EOL;
    foreach ($alunos as $aluno) {
        $situacao = $aluno["nota"] >= 7 ? "APROVADO" : "REPROVADO";
        echo $aluno["nome"] . " - " . $aluno["nota"] . " - $situacao" . PHP_EOL;
    }
}

// Função que calcula a média da turma
function calcularMedia($alunos) {
    $soma = 0;
    foreach ($alunos as $aluno) {
        $soma = $soma + $aluno["nota"];
    }
    return $soma / count($alunos);
}

// Função que conta quantos alunos foram aprovados
function contarAprovados($alunos) {
    $contador = 0;
    foreach ($alunos as $aluno) {
        if ($aluno["nota"] >= 7) {
            $contador = $contador + 1;
        }
    }
    return $contador;
}

// Função que conta quantos alunos foram reprovados
function contarReprovados($alunos) {
    $contador = 0;
    foreach ($alunos as $aluno) {
        if ($aluno["nota"] < 7) {
            $contador = $contador + 1;
        }
    }
    return $contador;
}

// Função que mostra o resumo final
function mostrarResumo($media, $aprovados, $reprovados) {
    echo PHP_EOL . "Quantidade de alunos: " . ($aprovados + $reprovados) . PHP_EOL;
    echo "Aprovados: $aprovados" . PHP_EOL;
    echo "Reprovados: $reprovados" . PHP_EOL;
    echo "Média da turma: " . number_format($media, 2, ',', '.') . PHP_EOL;
}

// ===== Programa principal (seguindo o formato sugerido no enunciado) =====
$alunos = cadastrarAlunos();
listarAlunos($alunos);
$media = calcularMedia($alunos);
$aprovados = contarAprovados($alunos);
$reprovados = contarReprovados($alunos);
mostrarResumo($media, $aprovados, $reprovados);