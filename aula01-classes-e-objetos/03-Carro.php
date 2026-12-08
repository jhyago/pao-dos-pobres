<?php

/*
 * =====================================================================
 *  AULA 01 - CLASSE CARRO (exercício feito em aula)
 * =====================================================================
 *
 *  Enunciado: "Construam a classe Carro com 3 características e com um método de acelerar."
 *
 *  Repare que esta classe NÃO tem construtor (__construct).
 *  Por isso, criamos o carro vazio com "new Carro()" e depois
 *  preenchemos as propriedades uma por uma (veja 04-usando-o-Carro.php).
 *  Compare com a classe Livro, que exige os dados logo no "new".
 */

class Carro
{
    // ---------------- PROPRIEDADES (o que o carro TEM) ----------------
    public string $modelo;            // texto, ex.: "Marea Turbo"
    public int $ano;                  // número inteiro, ex.: 2004
    public int $velocidadeAtual = 0;  // todo carro começa parado (0 km/h)

    // ---------------- MÉTODOS (o que o carro FAZ) ----------------

    /*
     * Acelera o carro. A quantidade de km/h chega entre parênteses.
     * Ex.: $carro->acelerar(60);  -> soma 60 na velocidade atual.
     */
    public function acelerar(int $velocidade)
    {
        // "A velocidade DESTE carro recebe ela mesma + a velocidade que chegou"
        $this->velocidadeAtual += $velocidade;

        echo "{$this->modelo}: você está a {$this->velocidadeAtual} km/h.<br>";
    }
}
