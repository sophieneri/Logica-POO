<?php

class Livro
{
    public $titulo;
    public $autor;

    public function __construct($titulo, $autor)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }

    public function exibirInfo()
    {
        echo "Título: " . $this->titulo . "\n";
        echo "Autor: " . $this->autor . "\n\n";
    }
}

// Criando os livros
$livro1 = new Livro("A Culpa é das Estrelas", "John Green");
$livro2 = new Livro("Harry Potter", "J.K. Rowling");
$livro3 = new Livro("O Pequeno Príncipe", "Antoine de Saint-Exupéry");

// Armazenando em um array
$livros = [$livro1, $livro2, $livro3];

// Percorrendo os livros
foreach ($livros as $livro) {
    $livro->exibirInfo();
}

?>