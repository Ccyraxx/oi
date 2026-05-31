<?php

$numero = array();

for ($i=1; $i <= 10; $i++) {
    $numeroAleatorio = rand(1, 100);
    array_push($numero, $numeroAleatorio);
}


print_r($numero);
echo max($numero);
$soma = array_sum($numero);
echo "\n" . $media = $soma / 10;