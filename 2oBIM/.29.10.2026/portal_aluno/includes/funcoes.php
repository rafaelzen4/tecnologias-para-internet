<?php
// 25: retorna verdadeiro se o e-mail for válido.
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// 26 (bônus): remove espaços das extremidades.
function limparTexto($texto) {
    return trim($texto);
}
