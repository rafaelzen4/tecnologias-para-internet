<?php

while (true) {
    echo "Primeiro número: ";
    $entrada1 = trim(fgets(STDIN));

    if (is_numeric($entrada1)) {
        $numero1 = (float) $entrada1;
        break;
    }

    echo "Valor inválido. Digite apenas números.\n";
}


while (true) {
    echo "Segundo número: ";
    $entrada2 = trim(fgets(STDIN));

    if (is_numeric($entrada2)) {
        $numero2 = (float) $entrada2;
        break;
    }

    echo "Valor inválido. Digite apenas números.\n";
}


while (true) {
    echo "Operação (+, -, *, /): ";
    $operacao = trim(fgets(STDIN));

    if (
        $operacao == "+" ||
        $operacao == "-" ||
        $operacao == "*" ||
        $operacao == "/"
    ) {
        break;
    }

    echo "Operação inválida. Digite apenas +, -, * ou /.\n";
}


echo "\nResultado:\n";

switch ($operacao) {

    case "+":
        $resultado = $numero1 + $numero2;
        echo "$numero1 + $numero2 = $resultado\n";
        break;

    case "-":
        $resultado = $numero1 - $numero2;
        echo "$numero1 - $numero2 = $resultado\n";
        break;

    case "*":
        $resultado = $numero1 * $numero2;
        echo "$numero1 * $numero2 = $resultado\n";
        break;

    case "/":
        if ($numero2 != 0) {
            $resultado = $numero1 / $numero2;
            echo "$numero1 / $numero2 = $resultado\n";
        } else {
            echo "A operação não pode ser realizada, pois não é possível dividir por zero.\n";
        }
        break;
}

?>