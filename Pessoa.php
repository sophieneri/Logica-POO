<?php

class Pessoa
{
    public $nome;

    public function __construct($nome)
    {
        $this->nome = $nome;
    }

    public function __destruct()
    {
        echo "Objeto " . $this->nome . " foi destruído";
    }
}

// Criando um objeto
$pessoa = new Pessoa("Maria");

// Destruindo o objeto
unset($pessoa);

?>