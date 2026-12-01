<?php

class Funcionario
{
    public $nome;
    public $salario;

    public function __construct($nome, $salario)
    {
        $this->nome = $nome;
        $this->salario = $salario;
    }

    public function aumentarSalario($percentual)
    {
        $this->salario += $this->salario * $percentual / 100;
    }
}

// Criando funcionário
$funcionario = new Funcionario("João", 2500);

echo "Funcionário: " . $funcionario->nome . "\n";
echo "Salário antes: R$ " . $funcionario->salario . "\n";

// Aplicando aumento de 10%
$funcionario->aumentarSalario(10);

echo "Salário depois: R$ " . $funcionario->salario;

?>