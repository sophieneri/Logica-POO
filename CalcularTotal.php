<?php

class Produto
{
    public $nome;
    public $preco;
    public $quantidade;

    public function __construct($nome, $preco, $quantidade)
    {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->quantidade = $quantidade;
    }

    public function calcularTotal()
    {
        return $this->preco * $this->quantidade;
    }
}

// Criando os produtos
$produto1 = new Produto("Teclado", 100, 2);
$produto2 = new Produto("Mouse", 50, 3);
$produto3 = new Produto("Monitor", 800, 1);

// Exibindo os totais
echo $produto1->nome . ": R$ " . $produto1->calcularTotal() . "\n";
echo $produto2->nome . ": R$ " . $produto2->calcularTotal() . "\n";
echo $produto3->nome . ": R$ " . $produto3->calcularTotal() . "\n";

?>