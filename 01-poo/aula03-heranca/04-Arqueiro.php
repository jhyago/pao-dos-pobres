<?php

/*
 * =====================================================================
 *  AULA 03 - CLASSE FILHA: ARQUEIRO  (protected x private)
 * =====================================================================
 *
 *  O Arqueiro É UM Personagem e acrescenta FLECHAS e ATIRAR.
 */

require_once '01-Personagem.php';

class Arqueiro extends Personagem {

    /*
     * Repare: aqui usamos PRIVATE, e não protected. Qual a diferença?
     *
     * Com private, SÓ a classe Arqueiro mexe nas flechas.
     * Se um dia criarmos "class ArqueiroElfo extends Arqueiro",
     * o ArqueiroElfo NÃO vai conseguir usar $this->flechas.
     *
     * Regra prática:
     *   - Os filhos vão precisar dessa informação? -> protected
     *   - É um detalhe só desta classe?            -> private
     */
    private int $flechas;

    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, int $flechas) {
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas);

        $this->flechas = $flechas;
    }

    public function atirar(Personagem $alvo) {
        if ($this->flechas <= 0) {
            echo "{$this->nome} está sem flechas! <br>";
            return;
        }

        /*
         * O -- quer dizer "diminui 1".
         * É o mesmo que: $this->flechas = $this->flechas - 1;
         * (E o ++ quer dizer "aumenta 1".)
         */
        $this->flechas--;

        echo "{$this->classe} {$this->nome} atira uma flecha em {$alvo->classe} {$alvo->nome}. <br>";

        $alvo->receberDano(30);
    }
}
