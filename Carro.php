<?php

class Carro
{
    public $marca;
    public $modelo;
    public $ano;

    public function __construct($marca, $modelo, $ano)
    {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
    }

    public function idade()
    {
        return date("Y") - $this->ano;
    }
}

// Criando um veículo
$carro = new Carro("Toyota", "Corolla", 2020);

// Exibindo informações
echo "Marca: " . $carro->marca . "\n";
echo "Modelo: " . $carro->modelo . "\n";
echo "Ano: " . $carro->ano . "\n";
echo "Idade: " . $carro->idade() . " anos";

?>