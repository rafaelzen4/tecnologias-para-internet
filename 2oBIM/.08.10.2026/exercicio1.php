<?php

$nome = "";
$curso = "";
$idade = "";

$erro = "";
$mostrarResultado = false;

if (isset($_POST["enviar"])) {

    $nome = $_POST["nome"];
    $curso = $_POST["curso"];
    $idade = $_POST["idade"];

    $idadeNumerica = (int) $idade;

    if ($nome == "" || $idadeNumerica <= 0) {

        $erro = "Existem dados inválidos.";

    } else {

        $mostrarResultado = true;

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastro de Aluno</title>
</head>

<body>

    <h1>Cadastro de Aluno</h1>

    <form method="POST">

        <label for="nome">
            Nome:
        </label>

        <input
            type="text"
            id="nome"
            name="nome"
            value="<?php echo $nome; ?>"
        >

        <br><br>

        <label for="curso">
            Curso:
        </label>

        <input
            type="text"
            id="curso"
            name="curso"
            value="<?php echo $curso; ?>"
        >

        <br><br>

        <label for="idade">
            Idade:
        </label>

        <input
            type="number"
            id="idade"
            name="idade"
            value="<?php echo $idade; ?>"
        >

        <br><br>

        <button type="submit" name="enviar">
            Cadastrar
        </button>

    </form>

    <?php

    if ($erro != "") {

        echo "<h2>ERRO</h2>";
        echo "<p>{$erro}</p>";

    }

    if ($mostrarResultado == true) {

        echo "<h2>Dados do aluno</h2>";

        echo "<p>Nome: {$nome}</p>";
        echo "<p>Curso: {$curso}</p>";
        echo "<p>Idade: {$idadeNumerica} anos</p>";

    }

    ?>

</body>
</html>