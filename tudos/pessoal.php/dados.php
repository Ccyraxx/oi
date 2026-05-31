<?php

$dado1 = rand(1, 6);
$dado2 = rand(1, 6);

print ("O valor do primeiro dado é: " . $dado1 . "\n");
print ("O valor do segundo dado é: " . $dado2 . "\n");

if ($dado1 > $dado2) {
    print("O primeiro dado ganhou!!\n");
}else {
    print("O segundo dado ganhou!!\n");
}