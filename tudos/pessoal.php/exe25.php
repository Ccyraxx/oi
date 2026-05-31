<?php

class Animal{

    private $nome;
    private $especie;
    private $raca;
    private $genero;

    function emitirSom(){
        switch ($this->especie) {
            case 'gato':
                print("-----SOM DO ANIMAL-----\n");
                print("miau miau miau miau miau\n");
                print("-----------------------");
                break;
            case 'cachorro':
                print("-----SOM DO ANIMAL-----\n");
                print("Au Au Au Au Au\n");
                print("-----------------------");
                break;
            case 'cobra':
                print("-----SOM DO ANIMAL-----\n");
                print("shhh shhh shhh shhh shhh\n");
                print("-----------------------");
            default:
                // Código se não for nenhuma das opções anteriores
                break;
        }
    }

    public function getNome()
    {
        return $this->nome;
    }
    public function setNome($nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    public function getEspecie()
    {
        return $this->especie;
    }
    public function setEspecie($especie): self
    {
        $this->especie = $especie;

        return $this;
    }

    public function getRaca()
    {
        return $this->raca;
    }
    public function setRaca($raca): self
    {
        $this->raca = $raca;

        return $this;
    }

    public function getGenero()
    {
        return $this->genero;
    }
    public function setGenero($genero): self
    {
        $this->genero = $genero;

        return $this;
    }
}
$animal = new Animal();
$animal->setNome(readline("Nome: "));
$animal->setEspecie(readline("Especie: "));
$animal->setRaca(readline("Raça: "));
$animal->setGenero(readline("Genero: "));
$animal->emitirSom();