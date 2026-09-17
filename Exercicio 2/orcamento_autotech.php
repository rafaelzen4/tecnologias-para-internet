<?php
// ===== AutoTech Serviços Automotivos - Orçamento de Serviço =====

// Função auxiliar para ler dados digitados no terminal
function ler($mensagem) {
    echo $mensagem;
    return trim(fgets(STDIN));
}

// ---------- RF01: Identificação do orçamento ----------
$numeroOrcamento = str_pad(rand(0, 9999), 4, "0", STR_PAD_LEFT);
$dataAtual = date("d/m/Y");

// ---------- RF02: Dados do cliente ----------
$nomeCliente = ler("Nome do cliente: ");
$telefoneCliente = ler("Telefone do cliente: ");

// ---------- RF03: Dados do veículo ----------
$modeloVeiculo = ler("Modelo do veículo: ");
$marcaVeiculo = ler("Marca do veículo: ");
$anoVeiculo = (int) ler("Ano do veículo: ");
$placaVeiculo = ler("Placa do veículo: ");
$kmAtual = (int) ler("Quilometragem atual: ");

// ---------- RF04: Serviço ----------
$descricaoServico = ler("Descrição do serviço: ");
$valorHora = (float) ler("Valor da hora de mão de obra (R$): ");
$qtdHoras = (int) ler("Quantidade de horas previstas: ");
$valorMaoDeObra = $valorHora * $qtdHoras;

// ---------- RF05: Peças ----------
$nomePeca = ler("Nome da peça: ");
$valorUnitarioPeca = (float) ler("Valor unitário da peça (R$): ");
$qtdPeca = (int) ler("Quantidade necessária: ");
$custoPecas = $valorUnitarioPeca * $qtdPeca;

// ---------- RF06: Materiais adicionais ----------
$materiaisAdicionais = (float) ler("Estimativa de materiais adicionais (R$): ");

// ---------- RF07: Cálculo do orçamento ----------
$total = $valorMaoDeObra + $custoPecas + $materiaisAdicionais;
$parcela = $total / 3;

// ---------- RF08: Comprovante ----------
echo "\n============ COMPROVANTE DE ORÇAMENTO ============\n";
echo "Nº Orçamento: $numeroOrcamento\n";
echo "Data: $dataAtual\n";
echo "---------------------------------------------------\n";
echo "Cliente: $nomeCliente\n";
echo "Telefone: $telefoneCliente\n";
echo "---------------------------------------------------\n";
echo "Veículo: $marcaVeiculo $modeloVeiculo ($anoVeiculo)\n";
echo "Placa: $placaVeiculo\n";
echo "Km atual: $kmAtual km\n";
echo "---------------------------------------------------\n";
echo "Serviço: $descricaoServico\n";
echo "Mão de obra: R$ " . number_format($valorMaoDeObra, 2, ',', '.') . "\n";
echo "Peça ($nomePeca): R$ " . number_format($custoPecas, 2, ',', '.') . "\n";
echo "Materiais adicionais: R$ " . number_format($materiaisAdicionais, 2, ',', '.') . "\n";
echo "---------------------------------------------------\n";
echo "TOTAL: R$ " . number_format($total, 2, ',', '.') . "\n";
echo "3x de R$ " . number_format($parcela, 2, ',', '.') . "\n";
echo "===================================================\n";