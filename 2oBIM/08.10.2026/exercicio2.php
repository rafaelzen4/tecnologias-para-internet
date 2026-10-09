<?php

$nome = "";
$nota1 = "";
$nota2 = "";

$media = null;
$situacao = "";
$erro = "";

if (isset($_POST["calcular"])) {

    $nome = $_POST["nome"];
    $nota1 = $_POST["nota1"];
    $nota2 = $_POST["nota2"];

    $nota1Numerica = (float) $nota1;
    $nota2Numerica = (float) $nota2;

    if (
        $nota1Numerica < 0 ||
        $nota1Numerica > 10 ||
        $nota2Numerica < 0 ||
        $nota2Numerica > 10
    ) {

        $erro = "Existe uma nota inválida.";

    } else {

        $media = ($nota1Numerica + $nota2Numerica) / 2;

        if ($media >= 7) {

            $situacao = "APROVADO";

        } elseif ($media >= 4) {

            $situacao = "RECUPERAÇÃO";

        } else {

            $situacao = "REPROVADO";

        }

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculadora de Média</title>
</head>

<body>

    <h1>Calculadora de Média</h1>

    <form method="POST">

        <label for="nome">
            Nome do aluno:
        </label>

        <input
            type="text"
            id="nome"
            name="nome"
            value="<?php echo $nome; ?>"
        >

        <br><br>

        <label for="nota1">
            Nota 1:
        </label>

        <input
            type="number"
            id="nota1"
            name="nota1"
            step="0.01"
            value="<?php echo $nota1; ?>"
        >

        <br><br>

        <label for="nota2">
            Nota 2:
        </label>

        <input
            type="number"
            id="nota2"
            name="nota2"
            step="0.01"
            value="<?php echo $nota2; ?>"
        >

        <br><br>

        <button type="submit" name="calcular">
            Calcular média
        </button>

    </form>

    <?php

    if ($erro != "") {

        echo "<h2>ERRO</h2>";
        echo "<p>{$erro}</p>";

    }

    if ($media !== null) {

        echo "<h2>RESULTADO</h2>";

        echo "<p>Aluno: {$nome}</p>";

        echo "<p>Nota 1: "
            . number_format($nota1Numerica, 2, ",", ".")
            . "</p>";

        echo "<p>Nota 2: "
            . number_format($nota2Numerica, 2, ",", ".")
            . "</p>";

        echo "<p>Média: "
            . number_format($media, 2, ",", ".")
            . "</p>";

        echo "<p>Situação: {$situacao}</p>";

    }

    ?>

</body>
</html>