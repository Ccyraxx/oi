<?php

class Cidade
{
    private $nome;
    private $populacao;
    private $area;

    public function __construct()
    {
        $this->nome;
        $this->populacao;
        $this->area;
    }
    public function aumentarPopulacao($qtd)
    {
        $this->populacao += $qtd;
    }
    public function mudarNome($novoNome)
    {
        $this->nome = $novoNome;
    }
    public function expandirArea($qtd)
    {
        $this->area += $qtd;
    }
    public function reduzirArea($qtd)
    {
        $this->area -= $qtd;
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

    public function getPopulacao()
    {
        return $this->populacao;
    }
    public function setPopulacao($populacao): self
    {
        $this->populacao = $populacao;
        return $this;
    }

    public function getArea()
    {
        return $this->area;
    }
    public function setArea($area): self
    {
        $this->area = $area;
        return $this;
    }
}

$cidade = new Cidade();
$cidade->setNome(readline("Informe o nome da cidade:\n "));
$cidade->setPopulacao(readline("Informe a população da cidade:\n "));
$cidade->setArea(readline("Informe a area da cidade:\n "));

while (true) {
    echo "\n--- MENU ---\n";
    echo "1 - Mostrar dados\n";
    echo "2 - Aumentar população\n";
    echo "3 - Mudar nome\n";
    echo "4 - Expandir área\n";
    echo "5 - Reduzir área\n";
    echo "0 - Sair\n";

    $opcao = (int)readline("Escolha: ");

    if ($opcao == 0) {
        echo "Encerrando...\n";
        break;
    }

    switch ($opcao) {
        case 1:
            echo "Cidade: " . $cidade->getNome() . "\n";
            echo "População: " . $cidade->getPopulacao() . "\n";
            echo "Área: " . $cidade->getArea() . " km²\n";
            break;
        case 2:
            $qtd = (int)readline("Quanto aumentar? ");
            $cidade->aumentarPopulacao($qtd);
            break;
        case 3:
            $novoNome = readline("Novo nome: ");
            $cidade->mudarNome($novoNome);
            break;
        case 4:
            $qtd = (float)readline("Quanto expandir? ");
            $cidade->expandirArea($qtd);
            break;
        case 5:
            $qtd = (float)readline("Quanto reduzir? ");
            $cidade->reduzirArea($qtd);
            break;
        default:
            echo "Opção inválida!\n";
    }
}
