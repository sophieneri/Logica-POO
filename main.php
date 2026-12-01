<?php

require_once "Usuario.php";
require_once "Pessoa.php";
require_once "Livro.php";
require_once "Produto.php";
require_once "ContaBancaria.php";
require_once "Funcionario.php";
require_once "Calculadora.php";
require_once "Data.php";
require_once "Carro.php";
require_once "Animal.php";

echo "===== 1. USUARIO =====\n";

$usuario = new Usuario("Sophie", "sophie@email.com");

echo "Nome: " . $usuario->getNome() . "\n";
echo "Email: " . $usuario->getEmail() . "\n\n";


echo "===== 2. PESSOA =====\n";

$pessoa = new Pessoa("Maria");
unset($pessoa);

echo "\n\n===== 3. LIVROS =====\n";

$livros = [
    new Livro("A Culpa é das Estrelas", "John Green"),
    new Livro("Harry Potter", "J.K. Rowling"),
    new Livro("O Pequeno Príncipe", "Antoine de Saint-Exupéry")
];

foreach ($livros as $livro) {
    $livro->exibirInfo();
}


echo "===== 4. PRODUTOS =====\n";

$produto1 = new Produto("Teclado", 100, 2);
$produto2 = new Produto("Mouse", 50, 3);
$produto3 = new Produto("Monitor", 800, 1);

echo $produto1->nome . ": R$ " . $produto1->calcularTotal() . "\n";
echo $produto2->nome . ": R$ " . $produto2->calcularTotal() . "\n";
echo $produto3->nome . ": R$ " . $produto3->calcularTotal() . "\n\n";


echo "===== 5. CONTA BANCARIA =====\n";

$conta = new ContaBancaria("Maria", 1000);

echo "Titular: " . $conta->titular . "\n";
$conta->depositar(500);
$conta->sacar(200);

echo "Saldo: R$ " . $conta->consultarSaldo() . "\n\n";


echo "===== 6. FUNCIONARIO =====\n";

$funcionario = new Funcionario("João", 2500);

echo "Salário antes: R$ " . $funcionario->salario . "\n";

$funcionario->aumentarSalario(10);

echo "Salário depois: R$ " . $funcionario->salario . "\n\n";


echo "===== 7. CALCULADORA =====\n";

echo "Soma: " . Calculadora::somar(10, 5) . "\n";
echo "Subtração: " . Calculadora::subtrair(10, 5) . "\n";
echo "Multiplicação: " . Calculadora::multiplicar(10, 5) . "\n";
echo "Divisão: " . Calculadora::dividir(10, 5) . "\n\n";


echo "===== 8. DATA =====\n";

$data = new Data(1, 12, 2026);

echo "Data: " . $data->formatar() . "\n\n";


echo "===== 9. CARRO =====\n";

$carro = new Carro("Toyota", "Corolla", 2020);

echo "Marca: " . $carro->marca . "\n";
echo "Modelo: " . $carro->modelo . "\n";
echo "Idade: " . $carro->idade() . " anos\n\n";


echo "===== 10. ANIMAIS =====\n";

$cachorro = new Cachorro();
$gato = new Gato();

echo "Cachorro: " . $cachorro->fazerSom() . "\n";
echo "Gato: " . $gato->fazerSom() . "\n";

echo "\n===== FIM DA ATIVIDADE =====";

?>