<?php

/**
 * Exercício 1 · Classe e objeto: o Gato
 * 
 * Enunciado: crie a classe Gato com nome e idade, um construtor que recebe os dois e o método miar(). Crie dois gatos (Mimi, 3 anos; Tom, 5 anos), faça os dois miarem e mostre a idade do Tom.
 */

class Gato {
    public string $nome;
    public int $idade;

    public function __construct(string $nome, int $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function miar(): void {
        echo "{$this->nome} está miando! <br>";
    }
}

$mimi = new Gato("Mimi", 3);
$tom = new Gato("Tom", 5);

$mimi->miar();
$tom->miar();

echo "{$tom->nome} tem {$tom->idade} anos de idade";

