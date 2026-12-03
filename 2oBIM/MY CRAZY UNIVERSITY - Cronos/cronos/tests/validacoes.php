<?php
require __DIR__.'/../includes/funcoes.php';
$falhas=0;
function teste(string $nome, bool $ok): void { global $falhas; echo ($ok?'PASSOU':'FALHOU').' | '.$nome.PHP_EOL; if(!$ok) $falhas++; }
$curso=['nome'=>'Crononáutica','categoria'=>'Engenharia','carga_horaria'=>'120'];
$viajante=['nome'=>'Luna Tempo','email'=>'luna@example.test','ano_origem'=>'2145','status'=>'Ativo','curso_id'=>'1'];
teste('Curso válido',validarCurso($curso)[1]===[]);
teste('Viajante válido',validarViajante($viajante)[1]===[]);
teste('Carga horária inválida',count(validarCurso(array_replace($curso,['carga_horaria'=>'39']))[1])===1);
teste('E-mail inválido',count(validarViajante(array_replace($viajante,['email'=>'invalido']))[1])===1);
teste('Ano fora dos limites',count(validarViajante(array_replace($viajante,['ano_origem'=>'10000']))[1])===1);
teste('Curso_id como array rejeitado',count(validarViajante(array_replace($viajante,['curso_id'=>['1']]))[1])===1);
teste('Categoria forjada rejeitada',count(validarCurso(array_replace($curso,['categoria'=>'Inexistente']))[1])===1);
teste('Nome vazio rejeitado',count(validarCurso(array_replace($curso,['nome'=>' ']))[1])===1);
teste('HTML escapado',e('<script>')==='&lt;script&gt;');
teste('ID de SQL injection rejeitado',inteiro('1 OR 1=1')===false);
echo 'Falhas: '.$falhas.PHP_EOL; exit($falhas?1:0);
