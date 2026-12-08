<?php

/**
 * Exercício 2 · Métodos que devolvem valor: o Retângulo
 * 
 * Enunciado: crie a classe Retangulo com largura e altura. Faça area() e perimetro() usando return, e exibir() que escreve a frase usando os dois. Teste com 4x3 e 10x2.
 * 
 * area = largura x altura
 * 
 * perimetro = 2 x (largura + altura)
 */

class Retangulo { 
    public int $largura;
    public int $altura;

    public function __construct(int $largura, int $altura) {
        $this->largura = $largura;
        $this->altura = $altura;
    }

    public function area(): int {
        return $this->largura * $this->altura;
    }

    public function perimetro(): int {
        return 2 * ($this->largura + $this->altura);
    }

    public function exibir(): void {
        echo "Retângulo {$this->largura} X {$this->altura}: área {$this->area()}, perímetro: {$this->perimetro()}. <br>";
    }
}

$a = new Retangulo(4, 3);
$b = new Retangulo(10, 2);

$a->exibir();
$b->exibir();