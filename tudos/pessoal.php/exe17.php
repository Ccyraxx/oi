<?php

$nomes = array();
$gmails = array();
$idades = array();

$numero = readline("São quantas pessoas que irão da seus dados?\n");

$pessoas = [];
for ($i = 0; $i < $numero; $i++) {
    $pessoas[] = [
        'nome' => readline("Nome: "),
        'gmail' => readline("Email: "),
        'idade' => readline("Idade: ")
    ];
}
array_pop($pessoas);//tirar o ultimo array que foi colocado!
var_dump($pessoas);