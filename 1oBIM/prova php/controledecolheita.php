<?php

// calculo do valor estimado da produção
function calcularValorProducao($quantidade, $valorKg)
{
    return $quantidade * $valorKg;
}

// funcao que classifica producao
function classificarProducao($valorTotal)
{
    if ($valorTotal < 5000) {
        return "Produção de pequeno porte";
    } elseif ($valorTotal < 20000) {
        return "Produção de médio porte";
    } else {
        return "Produção de grande porte";
    }
}

// formatando valores
function formatarDinheiro($valor)
{
    return number_format($valor, 2, ",", ".");
}


// codigo pra colheita
$codigoColheita = "COL-" . date("YmdHis");

// data de hoje
$dataAtual = date("d/m/Y");

echo "========================================\n";
echo "       CONTROLE DE COLHEITA\n";
echo "========================================\n\n";

echo "Código da colheita: $codigoColheita\n";
echo "Data: $dataAtual\n\n";


// nome 
echo "Nome do responsável: ";
$responsavel = trim(fgets(STDIN));


// quantidade de culturas
echo "Quantas culturas serão registradas? ";
$quantidadeCulturas = (int) trim(fgets(STDIN));


// array de culturas validas
$culturas = [];

$totalQuantidade = 0;
$totalValorColheita = 0;


// cadastro das culturas
for ($i = 1; $i <= $quantidadeCulturas; $i++) {

    echo "\n----------------------------------------\n";
    echo "Cadastro da cultura $i\n";
    echo "----------------------------------------\n";

    echo "Nome da cultura: ";
    $nome = trim(fgets(STDIN));

    echo "Quantidade produzida em kg: ";
    $quantidade = (float) trim(fgets(STDIN));

    echo "Valor estimado de venda por kg: R$ ";
    $valorKg = (float) trim(fgets(STDIN));


    // validando dados
    if ($quantidade <= 0 || $valorKg <= 0) {

        echo "\nRegistro inválido!\n";
        echo "A quantidade produzida e o valor por kg devem ser maiores que zero.\n";
        echo "Esta cultura será ignorada.\n";

        continue;
    }


    // calculando valor da producao
    $valorProducao = calcularValorProducao($quantidade, $valorKg);


    // armazenando dados no array
    $culturas[] = [
        "nome" => $nome,
        "quantidade" => $quantidade,
        "valorKg" => $valorKg,
        "valorProducao" => $valorProducao
    ];


    // atualizacao do total
    $totalQuantidade += $quantidade;
    $totalValorColheita += $valorProducao;
}


// quantidade de culturas que valem
$quantidadeValidas = count($culturas);


// classificando producao
$classificacao = classificarProducao($totalValorColheita);


echo "\n\n========================================\n";
echo "          RELATÓRIO FINAL\n";
echo "========================================\n";


// mostrando culturas que valem
if ($quantidadeValidas > 0) {

    foreach ($culturas as $indice => $cultura) {

        $numero = $indice + 1;

        echo "\nCultura $numero\n";
        echo "Nome: " . $cultura["nome"] . "\n";
        echo "Quantidade produzida: " . $cultura["quantidade"] . " kg\n";
        echo "Valor por kg: R$ " . formatarDinheiro($cultura["valorKg"]) . "\n";
        echo "Valor estimado da produção: R$ " . formatarDinheiro($cultura["valorProducao"]) . "\n";
    }

} else {

    echo "\nNenhuma cultura válida foi cadastrada.\n";
}


// resumo
echo "\n========================================\n";
echo "           RESUMO GERAL\n";
echo "========================================\n";

echo "Código da colheita: $codigoColheita\n";
echo "Data: $dataAtual\n";
echo "Responsável: $responsavel\n";
echo "Quantidade de culturas válidas: $quantidadeValidas\n";
echo "Quantidade total produzida: $totalQuantidade kg\n";
echo "Valor total estimado da colheita: R$ " . formatarDinheiro($totalValorColheita) . "\n";
echo "Classificação: $classificacao\n";

echo "========================================\n";

?>