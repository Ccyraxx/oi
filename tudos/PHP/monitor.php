<?php

class monitor{
    
    public $Polegadas, $Resolucao, $Marca, $Cor, $Voltagem;

    function listar(){
        echo "Monitor ligado!\n";
    }
    function desligar(){
        echo "Monitor desligador!\n";
    }
    function exibirImagem(){
        echo "Monitor exibindo imagem em " ,$this->Polegadas, " polegadas!\n";
    }
}
//primeiro
$monitor1 = new Monitor();
$monitor1->Polegadas = 23;
$monitor1->Resolucao = "1920x1080";
$monitor1->Marca = "aoc";
$monitor1->Cor = "preto";
$monitor1->Voltagem = 220;
$monitor1->listar();
$monitor1->desligar();
$monitor1->exibirImagem();
printf("Polegadas: %d | Marca: %s\n", $monitor1->Polegadas, $monitor1->Marca);

//segundo
$monitor2 = new Monitor();
$monitor2->Polegadas = 15;
$monitor2->Resolucao = "1920x1080";
$monitor2->Marca = "Machcreator";
$monitor2->Cor = "cinza";
$monitor2->Voltagem = 120;
$monitor2->listar();
$monitor2->desligar();
$monitor2->exibirImagem();
printf("Polegadas: %d | Marca: %s\n", $monitor2->Polegadas, $monitor2->Marca);