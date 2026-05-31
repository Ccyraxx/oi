<?php

class Livro{
    private $titulo;
    private $autor;
    private $genero;
    private $numpaginas;


    public function getTitulo()
    {
        return $this->titulo;
    }
    public function setTitulo($titulo): self
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getAutor()
    {
        return $this->autor;
    }
    public function setAutor($autor): self
    {
        $this->autor = $autor;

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

    public function getNumpaginas()
    {
        return $this->numpaginas;
    }
    public function setNumpaginas($numpaginas): self
    {
        $this->numpaginas = $numpaginas;

        return $this;
    }
}

$livro1 = new Livro();
$livro1->setTitulo(readline("Informe o título!\n"));
$livro1->setAutor(readline("Informe o Autor!\n"));
$livro1->setGenero(readline("Informe o genero!\n"));
$livro1->setNumpaginas(readline("Informe o numero de paginas!\n"));

$livro2 = new Livro();
$livro2->setTitulo(readline("Informe o título!\n"));
$livro2->setAutor(readline("Informe o Autor!\n"));
$livro2->setGenero(readline("Informe o genero!\n"));
$livro2->setNumpaginas(readline("Informe o numero de paginas!\n"));

$livro3 = new Livro();
$livro3->setTitulo(readline("Informe o título!\n"));
$livro3->setAutor(readline("Informe o Autor!\n"));
$livro3->setGenero(readline("Informe o genero!\n"));
$livro3->setNumpaginas(readline("Informe o numero de paginas!\n"));

$livroMaispag = $livro1;

if ($livro2->getNumpaginas() > $livroMaispag->getNumpaginas()) {
    $livroMaispag = $livro2;
}
if ($livro3->getNumpaginas() > $livroMaispag->getNumpaginas()) {
    $livroMaispag = $livro3;
}

echo "\n---Livro com mais paginas---\n";
echo "Titulo: " . $livroMaispag->getTitulo() . "\n";
echo "autor: " . $livroMaispag->getAutor() . "\n";
echo "getGenero: " . $livroMaispag->getGenero() . "\n";
echo "quantiade de paginas: " . $livroMaispag->getNumpaginas() . "\n";