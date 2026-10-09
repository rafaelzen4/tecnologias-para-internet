<?php

$nome = "";
$produto = "";
$preco = "";
$quantidade = "";
$tipoCliente = "comum";

$subtotal = null;
$percentualDesconto = 0;
$valorDesconto = 0;
$valorFinal = 0;

$erro = "";

if (isset($_POST["calcular"])) {

    $nome = $_POST["nome"];
    $produto = $_POST["produto"];
    $preco = $_POST["preco"];
    $quantidade = $_POST["quantidade"];
    $tipoCliente = $_POST["tipoCliente"];

    $precoNumerico = (float) $preco;
    $quantidadeNumerica = (int) $quantidade;

    if (
        $nome == "" ||
        $produto == "" ||
        $precoNumerico <= 0 ||
        $quantidadeNumerica <= 0
    ) {

        $erro = "Existem dados inválidos.";

    } else {

        // Calcula o subtotal
        $subtotal = $precoNumerico * $quantidadeNumerica;


        // Define o desconto pelo valor da compra
        if ($subtotal >= 500) {

            $percentualDesconto = 10;

        } elseif ($subtotal >= 200) {

            $percentualDesconto = 5;

        } else {

            $percentualDesconto = 0;

        }


        // Cliente premium recebe mais 2%
        if ($tipoCliente == "premium") {

            $percentualDesconto = $percentualDesconto + 2;

        }


        // Calcula o valor do desconto
        $valorDesconto =
            $subtotal * ($percentualDesconto / 100);


        // Calcula o valor final
        $valorFinal =
            $subtotal - $valorDesconto;

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Simulador de Pedido</title>
</head>

<body>

    <h1>Simulador de Pedido</h1>

    <form method="POST">

        <label for="nome">
            Nome do cliente:
        </label>

        <input
            type="text"
            id="nome"
            name="nome"
            value="<?php echo $nome; ?>"
        >

        <br><br>

        <label for="produto">
            Produto:
        </label>

        <input
            type="text"
            id="produto"
            name="produto"
            value="<?php echo $produto; ?>"
        >

        <br><br>

        <label for="preco">
            Preço unitário:
        </label>

        <input
            type="number"
            id="preco"
            name="preco"
            step="0.01"
            value="<?php echo $preco; ?>"
        >

        <br><br>

        <label for="quantidade">
            Quantidade:
        </label>

        <input
            type="number"
            id="quantidade"
            name="quantidade"
            value="<?php echo $quantidade; ?>"
        >

        <br><br>

        <label for="tipoCliente">
            Tipo de cliente:
        </label>

        <select id="tipoCliente" name="tipoCliente">

            <option
                value="comum"
                <?php
                if ($tipoCliente == "comum") {
                    echo "selected";
                }
                ?>
            >
                Comum
            </option>

            <option
                value="premium"
                <?php
                if ($tipoCliente == "premium") {
                    echo "selected";
                }
                ?>
            >
                Premium
            </option>

        </select>

        <br><br>

        <button type="submit" name="calcular">
            Calcular pedido
        </button>

    </form>

    <?php

    if ($erro != "") {

        echo "<h2>ERRO</h2>";
        echo "<p>{$erro}</p>";

    }

    if ($subtotal !== null) {

        echo "<h2>RESUMO DO PEDIDO</h2>";

        echo "<p>Cliente: {$nome}</p>";

        echo "<p>Produto: {$produto}</p>";

        echo "<p>Tipo de cliente: {$tipoCliente}</p>";

        echo "<p>Preço unitário: R$ "
            . number_format($precoNumerico, 2, ",", ".")
            . "</p>";

        echo "<p>Quantidade: {$quantidadeNumerica}</p>";

        echo "<p>Subtotal: R$ "
            . number_format($subtotal, 2, ",", ".")
            . "</p>";

        echo "<p>Desconto: {$percentualDesconto}%</p>";

        echo "<p>Valor do desconto: R$ "
            . number_format($valorDesconto, 2, ",", ".")
            . "</p>";

        echo "<p>Valor final: R$ "
            . number_format($valorFinal, 2, ",", ".")
            . "</p>";

    }

    ?>

</body>
</html>