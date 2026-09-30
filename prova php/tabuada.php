<?php

while (true) {
    echo "Informe um número inteiro entre 1 e 10: ";
    $entrada = trim(fgets(STDIN));

    if (is_numeric($entrada)) {
        $numero = (int) $entrada;

        if ($numero >= 1 && $numero <= 10 && $entrada == $numero) {
            break;
        }
    }

    echo "Valor inválido. Digite um número inteiro entre 1 e 10.\n";
}

echo "\nTabuada do $numero:\n";

for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;

    echo "$numero x $i = $resultado\n";
}

?>