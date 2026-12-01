<?php

class Calculadora
{
    public static function somar($a, $b)
    {
        return $a + $b;
    }

    public static function subtrair($a, $b)
    {
        return $a - $b;
    }

    public static function multiplicar($a, $b)
    {
        return $a * $b;
    }

    public static function dividir($a, $b)
    {
        if ($b != 0) {
            return $a / $b;
        } else {
            return "Não é possível dividir por zero!";
        }
    }
}

// Chamando os métodos diretamente pela classe
echo "Soma: " . Calculadora::somar(10, 5) . "\n";
echo "Subtração: " . Calculadora::subtrair(10, 5) . "\n";
echo "Multiplicação: " . Calculadora::multiplicar(10, 5) . "\n";
echo "Divisão: " . Calculadora::dividir(10, 5);

?>