<?php
// Função para cadastrar 4 alunos usando arrays associativos
function cadastrarAlunos() {
    $alunos = [];
    for ($i = 1; $i <= 4; $i++) {
        echo PHP_EOL . "--- Aluno $i ---" . PHP_EOL;
        $nome = readline("Nome: ");
        $idade = (int) readline("Idade: ");
        $nota = (float) readline("Nota: ");

        // Cada aluno é um array associativo com nome, idade e nota
        $aluno = [
            "nome" => $nome,
            "idade" => $idade,
            "nota" => $nota
        ];

        $alunos[] = $aluno; // adiciona esse aluno ao array principal
    }
    return $alunos;
}

// Função para verificar se um aluno está aprovado (nota >= 7)
function verificarSituacao($nota) {
    if ($nota >= 7) {
        return "APROVADO";
    } else {
        return "REPROVADO";
    }
}

// Função para listar todos os alunos usando foreach
function listarAlunos($alunos) {
    echo PHP_EOL . "===== LISTA DE ALUNOS =====" . PHP_EOL;
    foreach ($alunos as $aluno) {
        $situacao = verificarSituacao($aluno["nota"]);
        echo "Nome: " . $aluno["nome"] . PHP_EOL;
        echo "Idade: " . $aluno["idade"] . PHP_EOL;
        echo "Nota: " . $aluno["nota"] . PHP_EOL;
        echo "Situação: $situacao" . PHP_EOL;
        echo "---------------------" . PHP_EOL;
    }
}

// ===== Programa principal =====
$alunos = cadastrarAlunos();
listarAlunos($alunos);