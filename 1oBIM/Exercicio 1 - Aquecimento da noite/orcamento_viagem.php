<?php

// ============================================================
// SENAC TOUR
// SISTEMA DE ORÇAMENTO DE VIAGEM
// ============================================================


// ============================================================
// 1. APRESENTAÇÃO DO SISTEMA
// ============================================================

echo "=============================================\n";
echo "              SENAC TOUR\n";
echo "        ORÇAMENTO DE VIAGEM\n";
echo "=============================================\n\n";


// ============================================================
// 2. ENTRADA DE DADOS
// ============================================================

// Dados do cliente

$cliente = readline("Digite o nome do cliente: ");

$origem = readline("Digite a cidade de origem: ");

$destino = readline("Digite a cidade de destino: ");


// Quantidade de pessoas e dias

$quantidadeViajantes = (int) readline(
    "Digite a quantidade de viajantes: "
);

$quantidadeDias = (int) readline(
    "Digite a quantidade de dias da viagem: "
);


// ============================================================
// 3. ENTRADA DOS VALORES
// ============================================================

echo "\n";
echo "========== VALORES DA VIAGEM ==========\n";


// Valor da passagem por pessoa

$valorPassagem = (float) readline(
    "Digite o valor da passagem por pessoa: R$ "
);


// Valor de uma diária

$valorDiaria = (float) readline(
    "Digite o valor da diária: R$ "
);


// Alimentação diária por pessoa

$valorAlimentacao = (float) readline(
    "Digite o valor diário da alimentação por pessoa: R$ "
);


// Transporte por dia

$valorTransporte = (float) readline(
    "Digite o valor diário do transporte: R$ "
);


// Passeio por pessoa

$valorPasseio = (float) readline(
    "Digite o valor do passeio por pessoa: R$ "
);


// ============================================================
// 4. PROCESSAMENTO
// ============================================================


// ------------------------------------------------------------
// 4.1 TOTAL DAS PASSAGENS
// ------------------------------------------------------------

// Cada viajante paga uma passagem.
//
// Fórmula:
//
// valor da passagem × quantidade de viajantes

$totalPassagens =
    $valorPassagem * $quantidadeViajantes;


// ------------------------------------------------------------
// 4.2 TOTAL DA HOSPEDAGEM
// ------------------------------------------------------------

// A hospedagem é cobrada por diária.
//
// Fórmula:
//
// valor da diária × quantidade de dias

$totalHospedagem =
    $valorDiaria * $quantidadeDias;


// ------------------------------------------------------------
// 4.3 TOTAL DA ALIMENTAÇÃO
// ------------------------------------------------------------

// A alimentação depende de:
//
// valor diário × dias × viajantes

$totalAlimentacao =
    $valorAlimentacao
    * $quantidadeDias
    * $quantidadeViajantes;


// ------------------------------------------------------------
// 4.4 TOTAL DO TRANSPORTE
// ------------------------------------------------------------

// O transporte é calculado por dia.
//
// Fórmula:
//
// valor do transporte × quantidade de dias

$totalTransporte =
    $valorTransporte * $quantidadeDias;


// ------------------------------------------------------------
// 4.5 TOTAL DOS PASSEIOS
// ------------------------------------------------------------

// O passeio é cobrado por pessoa.
//
// Fórmula:
//
// valor do passeio × quantidade de viajantes

$totalPasseios =
    $valorPasseio * $quantidadeViajantes;


// ------------------------------------------------------------
// 4.6 TOTAL DA VIAGEM
// ------------------------------------------------------------

// Somamos todos os custos.

$totalViagem =
    $totalPassagens
    + $totalHospedagem
    + $totalAlimentacao
    + $totalTransporte
    + $totalPasseios;


// ------------------------------------------------------------
// 4.7 VALOR MÉDIO POR VIAJANTE
// ------------------------------------------------------------

// Dividimos o total da viagem pela quantidade
// de pessoas.

$valorPorViajante =
    $totalViagem / $quantidadeViajantes;


// ============================================================
// 5. IDENTIFICAÇÃO DO ORÇAMENTO
// ============================================================


// rand() gera um número aleatório.
//
// Neste caso, o número terá entre 10.000 e 99.999.

$numeroOrcamento =
    rand(10000, 99999);


// date() pega a data atual.
//
// d = dia
// m = mês
// Y = ano

$dataOrcamento =
    date("d/m/Y");


// ============================================================
// 6. SAÍDA DO SISTEMA
// ============================================================

echo "\n\n";

echo "=============================================\n";
echo "              SENAC TOUR\n";
echo "          ORÇAMENTO DE VIAGEM\n";
echo "=============================================\n\n";


// ============================================================
// 7. IDENTIFICAÇÃO DO ORÇAMENTO
// ============================================================

echo "Número do orçamento: $numeroOrcamento\n";

echo "Data: $dataOrcamento\n";


// ============================================================
// 8. DADOS DO CLIENTE
// ============================================================

echo "\n";
echo "---------------------------------------------\n";
echo "DADOS DO CLIENTE\n";
echo "---------------------------------------------\n";

echo "Cliente: $cliente\n";

echo "Origem: $origem\n";

echo "Destino: $destino\n";

echo "Quantidade de viajantes: $quantidadeViajantes\n";

echo "Quantidade de dias: $quantidadeDias\n";


// ============================================================
// 9. DETALHAMENTO DOS CUSTOS
// ============================================================

echo "\n";
echo "---------------------------------------------\n";
echo "DETALHAMENTO DOS CUSTOS\n";
echo "---------------------------------------------\n";


// number_format() transforma o número
// para o formato brasileiro.
//
// Exemplo:
//
// 1350
//
// fica:
//
// 1.350,00


echo "Passagens:    R$ "
    . number_format(
        $totalPassagens,
        2,
        ',',
        '.'
    )
    . "\n";


echo "Hospedagem:   R$ "
    . number_format(
        $totalHospedagem,
        2,
        ',',
        '.'
    )
    . "\n";


echo "Alimentação:  R$ "
    . number_format(
        $totalAlimentacao,
        2,
        ',',
        '.'
    )
    . "\n";


echo "Transporte:   R$ "
    . number_format(
        $totalTransporte,
        2,
        ',',
        '.'
    )
    . "\n";


echo "Passeios:     R$ "
    . number_format(
        $totalPasseios,
        2,
        ',',
        '.'
    )
    . "\n";


// ============================================================
// 10. TOTAL DA VIAGEM
// ============================================================

echo "\n";
echo "---------------------------------------------\n";

echo "TOTAL DA VIAGEM: R$ "
    . number_format(
        $totalViagem,
        2,
        ',',
        '.'
    )
    . "\n";


// ============================================================
// 11. VALOR POR VIAJANTE
// ============================================================

echo "VALOR POR VIAJANTE: R$ "
    . number_format(
        $valorPorViajante,
        2,
        ',',
        '.'
    )
    . "\n";


// ============================================================
// 12. FINALIZAÇÃO
// ============================================================

echo "---------------------------------------------\n";

echo "       ORÇAMENTO GERADO COM SUCESSO!\n";

echo "=============================================\n";