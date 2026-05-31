<?php

class Veiculo {
    private $capacidade;
    private $passagensVendidas;

    public function __construct($capacidade = 0) {
        $this->capacidade = $capacidade;
        $this->passagensVendidas = 0;
    }    

    public function venderPassagem($quantidade) {
        if ($this->passagensVendidas + $quantidade <= $this->capacidade) {
            $this->passagensVendidas += $quantidade;
            return true;
        } else {
            return false;
        }
    }

    public function getCapacidade() {
        return $this->capacidade;
    }

    public function setCapacidade($capacidade): self {
        $this->capacidade = $capacidade;
        return $this;
    }

    public function getPassagensVendidas() {
        return $this->passagensVendidas;
    }

    public function setPassagensVendidas($passagensVendidas): self {
        $this->passagensVendidas = $passagensVendidas;
        return $this;
    }
}

$capacidade = (int)readline("Informe a capacidade do veiculo: \n");
$veiculo = new Veiculo($capacidade);

while (true) {
    
    $qtd = (int)readline("\nQuantas passagens deseja comprar? (0 para sair): ");

    if ($qtd === 0) {
        echo "Encerrando o programa...\n";
        break;
    }

    if ($veiculo->venderPassagem($qtd)) {
        echo "CERTO!!! \nPassagem vendida com sucesso! Total vendidas: " . $veiculo->getPassagensVendidas() . "\n";
    } else {
        echo "ERROR!!! \nNão foi possível vender. Capacidade disponível: " . ($veiculo->getCapacidade() - $veiculo->getPassagensVendidas()) . "\n";
    }
}