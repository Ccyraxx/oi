<?php
/*
function numerosPares($n){
    return $n % 2 === 0;
}

$numeros = array();
$QuantidadeNumero = readline("Informe a quantidade de número que irá digitar!\n");

for ($i = 0; $i < $QuantidadeNumero; $i++) { 
    $numero = readline("Número: ");
    array_push($numeros, $numero);
}

$even = array_filter($numeros, 'numerosPares');
print_r($even);   
*/
/*
$numerosPares = array();
$numerosImpares = array();

$QuantidadeNumero = readline("Informe a quantidade de numero que ira digita!\n");

for ($i=0; $i < $QuantidadeNumero; $i++) { 
    $numero = readline("Numero: ");
    if ($numero % 2 === 0) {
        array_push($numerosPares, $numero);
    }else {
        array_push($numerosImpares, $numero);
    }
}

var_dump($numerosPares);
var_dump($numerosImpares);
*/
/*
$cars = array(12, 599, 100);
sort($cars);
print_r($cars);
*/

$matriz = [];

for ($i = 0; $i < 3; $i++) {
    $matriz[] = [
        'nome'   => readline("Nome: "),
        'idade'  => readline("Idade: "),
        'genero' => readline("Gênero: ")
    ];
}

var_dump($matriz); 