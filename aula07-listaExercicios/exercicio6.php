<?php

/**
 * Exercício 6 · Polimorfismo: a Fazenda
 * 
 * Enunciado: crie Animal (com nome protected e falar() que diz "faz um barulho"). 
 * Crie Cachorro, Gato e Vaca, cada um sobrescrevendo falar() (au-au, miau, muuu). 
 * Coloque os quatro (os três + um Animal genérico) num array e use foreach chamando falar() em todos.
*/

class Animal {
    protected string $nome;

    public function __construct(string $nome) {
        $this->nome = $nome;
    }

    public function falar(): void {
        echo "{$this->nome} faz um baraulho. <br>";
    }
}

class Cachorro extends Animal {
    public function falar(): void {
        echo "{$this->nome} faz au-au! <br>";
    }
}

class Gatao extends Animal {
    public function falar(): void {
        echo "{$this->nome} faz miau! <br>";
    }
}

class Vaca extends Animal {
    public function falar(): void {
        echo "{$this->nome} faz muuuu! <br>";
    }
}

$fazenda = [
    new Cachorro("Rex"),
    new Gatao("Garfield"),
    new Vaca("Mimosa"),
    new Animal("Pé Grande"),
];

foreach($fazenda as $animal){
    $animal->falar();
}