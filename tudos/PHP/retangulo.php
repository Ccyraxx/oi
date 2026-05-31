<?php

class Rentagulo{

    public $altura;
    public $base;

    function area(){
        $area = $this->base * $this->altura;
        return $area;
    }
    function perimetro(){
        return $this->base + $this->base + $this->altura + $this->altura;
    }
}
for ($i=1; $i < 3; $i++) { 
    $retangulo = new Rentagulo();
    $retangulo->base = readline("Informe a base:");
    $retangulo->altura = readline("Informe a altura:");
    $area = $retangulo->area();
    echo 'A area do retangulo e:'.$area."\n";
    echo 'O perimetro do retangulo e:'.$retagulo->perimetro();
}