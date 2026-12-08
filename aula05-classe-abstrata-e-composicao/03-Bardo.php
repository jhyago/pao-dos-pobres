<?php

/*
 * =====================================================================
 *  AULA 05 - BARDO: OUTRO JEITO DE COMPLETAR O MESMO HERÓI
 * =====================================================================
 *
 *  Mesma regra herdada (1 especial por batalha), golpe diferente.
 *  Compare com o 02-Ladino.php.
 */

require_once __DIR__ . '/01-Heroi.php';

class Bardo extends Heroi {

    #[Override]
    protected function golpeEspecial(Personagem $alvo): void {
        echo "{$this->nome} toca uma música ensurdecedora para {$alvo->nome}! <br>";
        $alvo->receberDano(30);
    }
}
