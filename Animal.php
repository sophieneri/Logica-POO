<?php

// Classe pai
class Animal
{
    public function fazerSom()
    {
        return "O animal está fazendo um som.";
    }
}

// Classe filha
class Cachorro extends Animal
{
    public function fazerSom()
    {
        return "Au Au";
    }
}

// Classe filha
class Gato extends Animal
{
    public function fazerSom()
    {
        return "Miau";
    }
}

// Criando os objetos
$cachorro = new Cachorro();
$gato = new Gato();

// Exibindo os sons
echo "Cachorro: " . $cachorro->fazerSom() . "\n";
echo "Gato: " . $gato->fazerSom();

?>