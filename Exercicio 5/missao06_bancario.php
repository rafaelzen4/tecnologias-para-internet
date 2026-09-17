<?php
// Função que cadastra as movimentações bancárias (tipo + valor)
function cadastrarMovimentacoes() {
    $movimentacoes = [];
    $quantidade = (int) readline("Quantas movimentações deseja cadastrar? ");

    for ($i = 1; $i <= $quantidade; $i++) {
        echo PHP_EOL . "--- Movimentação $i ---" . PHP_EOL;
        $tipo = readline("Tipo (deposito/saque): ");
        $valor = (float) readline("Valor: ");

        $movimentacoes[] = [
            "tipo" => $tipo,
            "valor" => $valor
        ];
    }
    return $movimentacoes;
}

// Função que mostra o extrato completo usando foreach
function listarExtrato($movimentacoes) {
    echo PHP_EOL . "===== EXTRATO =====" . PHP_EOL;
    foreach ($movimentacoes as $mov) {
        echo ucfirst($mov["tipo"]) . ": R$ " . number_format($mov["valor"], 2, ',', '.') . PHP_EOL;
    }
}

// Função que soma o total de depósitos
function calcularDepositos($movimentacoes) {
    $total = 0;
    foreach ($movimentacoes as $mov) {
        if ($mov["tipo"] === "deposito") {
            $total = $total + $mov["valor"];
        }
    }
    return $total;
}

// Função que soma o total de saques
function calcularSaques($movimentacoes) {
    $total = 0;
    foreach ($movimentacoes as $mov) {
        if ($mov["tipo"] === "saque") {
            $total = $total + $mov["valor"];
        }
    }
    return $total;
}

// Função que calcula o saldo final (depósitos - saques)
function calcularSaldo($totalDepositos, $totalSaques) {
    return $totalDepositos - $totalSaques;
}

// ===== Programa principal =====
$movimentacoes = cadastrarMovimentacoes();
listarExtrato($movimentacoes);

$totalDepositos = calcularDepositos($movimentacoes);
$totalSaques = calcularSaques($movimentacoes);
$saldo = calcularSaldo($totalDepositos, $totalSaques);

echo PHP_EOL . "Total depositado: R$ " . number_format($totalDepositos, 2, ',', '.') . PHP_EOL;
echo "Total sacado: R$ " . number_format($totalSaques, 2, ',', '.') . PHP_EOL;
echo "Saldo final: R$ " . number_format($saldo, 2, ',', '.') . PHP_EOL;