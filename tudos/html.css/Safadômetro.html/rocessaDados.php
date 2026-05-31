<?php

function somatorio(int $n){
    $somatorio = 0;
    for ($i = 1; $i <= $n; $i++) {
        $somatorio += $i;
    }
    return $somatorio;
}

function somaDigitos(int $numero){
    $soma = 0;
    while ($numero > 0) {
        $digito = $numero % 10;
        $soma += $digito;
        $numero = (int)($numero / 10);
    }
    return $soma;
}

function safadometro(int $dia, int $mes, int $ano) {
    $safadeza = somatorio($mes) + (somaDigitos($ano) * (50 - $dia)) / 10;
    $anjo = 100 - $safadeza;
    return [$anjo, $safadeza];
}

$dia = $_REQUEST['campo_dia'];
$mes = $_REQUEST['campo_mes'];
$ano = $_REQUEST['campo_ano'];

list($anjo, $safadeza) = safadometro($dia, $mes, $ano);

echo "Anjo: " . number_format($anjo, 1, ',', '.') . "% <br>";
echo "Safadeza: " . number_format($safadeza, 1, ',', '.') . "% <br>";

if ($safadeza > 50){
    echo "Ihhhhh seu safado 😏";
} else {
    echo "Você é um presentinho de Deus 😇";
}
?>
