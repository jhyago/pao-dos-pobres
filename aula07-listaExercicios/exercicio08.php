<?php

/*
    Enunciado: crie a classe abstract Forma com nome, o método abstrato area() e o método comum exibir() (que usa area() e mostra com 2 casas decimais). 
    
    Crie Quadrado (lado), Circulo (raio, use M_PI) e Triangulo (base e altura). 

    quadrado = lado * lado
    circulo = pi * raio * raio
    triangulo = (base * altura)/2
    
    Teste com Quadrado 4, Círculo 3 e Triângulo 5x2. Depois tente new Forma(...).
*/

abstract class Forma {
    protected string $nome;

    public function __construct(string $nome) {
        $this->nome = $nome;
    }

    public abstract function area(): float; 

    public function exibir(): void {
        $area = number_format($this->area(), 2, ',', ',');
        echo "{$this->nome}: área de {$area}. <br>";
    }
}

class Quadrado extends Forma { 
    private float $lado;

    public function __construct(float $lado) {
        parent::__construct("Quadrado");
        $this->lado = $lado;
    }

    public function area(): float {
        return $this->lado * $this->lado;
    }   
}

class Circulo extends Forma { 
    private float $raio;

    public function __construct(float $raio) {
        parent::__construct("Círculo");
        $this->raio = $raio;
    }

    public function area(): float {
        return M_PI * $this->raio * $this->raio;
    }
}

class Triangulo extends Forma {
    private float $base;
    private float $altura;

    public function __construct(float $base, float $altura) {
        parent::__construct("Triângulo");
        $this->base = $base;
        $this->altura = $altura;
    }

    public function area(): float {
        return ($this->base * $this->altura)/2;
    }
}

$formas = [
    new Quadrado(4),
    new Circulo(3),
    new Triangulo(5, 2)
];

foreach($formas as $forma) {
    $forma->exibir();
}