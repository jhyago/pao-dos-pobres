<?php

/**
 * Enunciado: 
 * 
 * - crie a classe Carteira com saldo private (começa em 0).
 * 
 * - Faça depositar($valor) e gastar($valor), ambos recusando valor zero ou negativo (“Valor inválido.”). 
 * 
 * - gastar também recusa se não houver saldo (“Saldo insuficiente.”). 
 * 
 * - Faça o getter getSaldo(). No fim, tente $carteira->saldo = 1000; e leia o erro em voz alta.
 */

class Carteira {

    private float $saldo = 0;

    public function depositar(float $valor): void {
        if($valor <= 0) {
            echo "Valor inválido. <br>";
            return;
        }

        $this->saldo += $valor;
        echo "Depositou R$ {$valor}. <br>";
    }

    public function gastar(float $valor): void {
        if($valor <= 0) {
            echo "Valor inválido. <br>";
            return;
        }

        if($valor > $this->saldo) {
            echo "Saldo Insuficiente. <br>";
            return;
        }

        $this->saldo -= $valor;
        echo "Gastou R$ {$valor}. <br>";
    }

    public function getSaldo(): float {
        return $this->saldo;
    }
}

$carteira = new Carteira();
$carteira->depositar(100); //depositou R$ 100 
$carteira->gastar(20); // gastou R$ 20
$carteira->gastar(100); // saldo insuficiente
$carteira->depositar(-5); // valor inválido

$carteira->saldo = 1000; // Error: Cannot modify property Carteira::$saldo from global scope.
