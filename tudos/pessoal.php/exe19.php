<?php

$produto = array('valor', 'preço', 'nota');

$valor = readline("Informe o nome que deseja!\n");

if (in_array($valor, $produto))/*procura dentro de um array o valor solicitado*/ {
    echo "ELEMENTO ENCONTRADO!!!\n";
    var_dump($produto);
}else{
    echo "Elemento não encontrado!";
}