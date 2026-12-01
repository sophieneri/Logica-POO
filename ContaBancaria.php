<?php

class ContaBancaria
{
    public $titular;
    private $saldo;

    public function __construct($titular, $saldo)
    {
        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    public function depositar($valor)
    {
        if ($valor > 0) {
            $this->saldo += $valor;
            echo "Depósito realizado!\n";
        }
    }

    public function sacar($valor)
    {
        if ($valor > 0 && $valor <= $this->saldo) {
            $this->saldo -= $valor;
            echo "Saque realizado!\n";
        } else {
            echo "Saldo insuficiente ou valor inválido!\n";
        }
    }

    public function consultarSaldo()
    {
        return $this->saldo;
    }
}

// Criando a conta
$conta = new ContaBancaria("Maria", 1000);

echo "Titular: " . $conta->titular . "\n";
echo "Saldo inicial: R$ " . $conta->consultarSaldo() . "\n";

$conta->depositar(500);
$conta->sacar(200);

echo "Saldo atual: R$ " . $conta->consultarSaldo();

?>