<?php

function somatorio(int $n){
    $soma = 0;
    for ($i = 1; $i <= $n; $i++) {
        $soma += $i;
    }
    return $soma;
}
function somaDigitos(int $numero){
    $soma = 0;
    while ($numero > 0) {
        $digito = $numero % 10;
        $soma += $digito; 
        $numero = intdiv($numero, 10); 
    }
    return $soma;
}
function safadao(int $dia, int $mes, int $ano){

    $safa = (somaDigitos($ano) * (50 - $dia)) / 10;
    $safadeza = somatorio($mes) + $safa;

    $anjo = 100 - $safadeza;

    echo "Não anjo: " . number_format($safadeza, 1, ',', '.') . "%\n";
    echo "Anjo: " . number_format($anjo, 1, ',', '.') . "%\n";
}

$dataDeNascimento = readline("Informe sua data de nascimento (ex: 1990-05-15):\n");

$dia = (int)date("d", strtotime($dataDeNascimento));
$mes = (int)date("m", strtotime($dataDeNascimento));
$ano = (int)date("Y", strtotime($dataDeNascimento));

safadao($dia, $mes, $ano);

