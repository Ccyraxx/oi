<?php

function inverteFrase($frase){
    $fraseInvertida = implode(' ', array_reverse(explode(' ', $frase)));
    return $fraseInvertida;
}

$frase = readline("Informe sua frase!\n");
$numeroDePalavras = str_word_count($frase);
$fraseEmMaiusculas = strtoupper($frase);

echo $numeroDePalavras . "\n";
echo $fraseEmMaiusculas . "\n";
echo inverteFrase($frase);