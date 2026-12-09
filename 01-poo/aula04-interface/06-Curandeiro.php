<?php

/*
 * =====================================================================
 *  AULA 04 - CURANDEIRO: HERDA E CUMPRE UM CONTRATO AO MESMO TEMPO
 * =====================================================================
 *
 *  O Curandeiro:
 *    extends Personagem   -> É UM personagem (tem nome, vida, atacar()...)
 *    implements PodeCurar -> PODE curar (é obrigado a ter curar())
 *
 *  A ordem é sempre: primeiro o extends, depois o implements.
 */

require_once __DIR__ . '/../aula03-heranca/01-Personagem.php';
require_once __DIR__ . '/05-PodeCurar.php';

class Curandeiro extends Personagem implements PodeCurar {

    /*
     * Repare: o Curandeiro não tem __construct.
     * Então ele usa o construtor do PAI (Personagem), com os 5 dados:
     *   new Curandeiro("Irmã Clara", 70, "Curandeira", "Orações", "Combate");
     */

    // Cumprindo o contrato: o jeito do Curandeiro de curar é rezando.
    public function curar(Personagem $aliado): void {
        echo "{$this->nome} reza por {$aliado->nome}. <br>";

        // beberPocao() existe em TODO personagem (está no Personagem).
        $aliado->beberPocao(15);
    }
}
