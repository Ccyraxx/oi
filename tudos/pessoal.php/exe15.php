<?php

class Livro
{
    private $titulo = [];
    private $autor = [];
    private $disponivel = [];

    function emprestar()
    {
        echo "--------LISTA DE TÍTULOS--------\n";
        for ($i = 0; $i < count($this->titulo); $i++) {
            echo "[$i] Livro: " . $this->titulo[$i] . "\n";
        }
        echo "--------------------------------\n";
        echo "Esses são os livros disponíveis!\n";

        $escolhido = readline("Qual você deseja pegar emprestado?\n");

        if (in_array($escolhido, $this->titulo)) {
            $indice = array_search($escolhido, $this->titulo);
            array_splice($this->titulo, $indice, 1); // remove e reorganiza
            echo "O título: '$escolhido' foi pego emprestado!\n";
        } else {
            echo "O título: '$escolhido' não existe na lista!\n";
        }
    }

    function devolver()
    {
        $tituloDevolver = readline("Qual título deseja devolver?\n");
        $this->titulo[] = $tituloDevolver; // adiciona de volta
        echo "O título '$tituloDevolver' foi devolvido!\n";

        // mostra lista atualizada
        foreach ($this->titulo as $i => $valor) {
            echo "Índice $i => $valor" . PHP_EOL;
        }
    }

    function listarDeLivros()
    {
        for ($i = 0; $i < count($this->titulo); $i++) {
            echo "Livro: " . $this->titulo[$i] . " | Autor: " . $this->autor[$i] . "\n";
        }
    }

    public function getTitulo()
    {
        return $this->titulo;
    }
    public function setTitulo($titulo): self
    {
        $this->titulo[] = $titulo;
        return $this;
    }

    public function getAutor()
    {
        return $this->autor;
    }
    public function setAutor($autor): self
    {
        $this->autor[] = $autor;
        return $this;
    }

    public function getDisponivel()
    {
        return $this->disponivel;
    }
    public function setDisponivel($disponivel): self
    {
        $this->disponivel[] = $disponivel;
        return $this;
    }
}

$biblioteca = new Livro();

while (true) {
    $tituloDoLivro = readline("Informe o título do livro (ou 'sair' para encerrar): ");
    if (strtolower($tituloDoLivro) === "sair") {
        break;
    }

    $nomeDoAutor = readline("Informe o autor do livro (ou 'sair' para encerrar): ");
    if (strtolower($nomeDoAutor) === "sair") {
        break;
    }

    $biblioteca->setTitulo($tituloDoLivro);
    $biblioteca->setAutor($nomeDoAutor);
}

$biblioteca->listarDeLivros();
$biblioteca->emprestar();
$biblioteca->devolver();
