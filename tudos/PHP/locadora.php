<?php

class Locadora
{

    private int $totalBicicletas;
    private int $biclicletasAlugadas;

    public function __construct() {}
    public function alugarBicicleta() {
        
    }
    public function devolverBicicleta() {}

    public function getTotalBicicletas()
    {
        return $this->totalBicicletas;
    }
    public function setTotalBicicletas($totalBicicletas): self
    {
        $this->totalBicicletas = $totalBicicletas;
        return $this;
    }

    public function getBiclicletasAlugadas()
    {
        return $this->biclicletasAlugadas;
    }
    public function setBiclicletasAlugadas($biclicletasAlugadas): self
    {
        $this->biclicletasAlugadas = $biclicletasAlugadas;
        return $this;
    }
}
