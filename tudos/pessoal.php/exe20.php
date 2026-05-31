<?php

$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

$pares = array_filter($numeros, function($n)/*criar um novo array*/  {
    return $n % 2 == 0;
});

echo "Números pares:\n";
var_dump($pares);   