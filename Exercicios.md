# Exercícios - LogicaPOO

## Módulo A — Cadastros, Encapsulamento e Ciclo de Vida

### 1. Usuario.php
Foi criada a classe `Usuario`, com os atributos privados nome e email. Foram utilizados construtor, getters e setters para acessar e modificar os dados.

### 2. Pessoa.php
Foi criada a classe `Pessoa`, utilizando o método mágico `__destruct()` para mostrar uma mensagem quando o objeto é destruído. O comando `unset()` foi utilizado para forçar a destruição.

### 3. Livro.php
Foi criada a classe `Livro`, contendo título e autor. Foram criados três objetos, armazenados em um array e exibidos utilizando `foreach`.

## Módulo B — Regras de Negócio Financeiras e Estoque

### 4. Produto.php
Foi criada a classe `Produto`, com nome, preço e quantidade. O método `calcularTotal()` realiza a multiplicação do preço pela quantidade.

### 5. ContaBancaria.php
Foi criada a classe `ContaBancaria`, com titular público e saldo privado. Os métodos depositar e sacar permitem realizar operações na conta, verificando o saldo disponível.

### 6. Funcionario.php
Foi criada a classe `Funcionario`, com nome e salário. O método `aumentarSalario()` calcula o reajuste de acordo com o percentual informado.

## Módulo C — Utilitários, Datas e Frota

### 7. Calculadora.php
Foi criada a classe `Calculadora`, com os métodos estáticos somar, subtrair, multiplicar e dividir. Os métodos foram chamados diretamente pela classe.

### 8. Data.php
Foi criada a classe `Data`, com dia, mês e ano. A função `checkdate()` foi utilizada para verificar se a data informada é válida. O método `formatar()` apresenta a data no padrão brasileiro.

### 9. Carro.php
Foi criada a classe `Carro`, com marca, modelo e ano. O método `idade()` utiliza `date('Y')` para calcular a idade do veículo.

## Módulo D — Especialização e Herança

### 10. Animal.php
Foi criada a classe pai `Animal` e duas classes filhas: `Cachorro` e `Gato`.

Foi utilizado `extends` para aplicar herança e o método `fazerSom()` foi sobrescrito nas classes filhas.

- Cachorro: Au Au.
- Gato: Miau.

## Conclusão

Com a realização dos exercícios, foi possível praticar os principais conceitos de Programação Orientada a Objetos em PHP, trabalhando com classes, objetos, encapsulamento, métodos, construtores, destrutores, métodos estáticos e herança.