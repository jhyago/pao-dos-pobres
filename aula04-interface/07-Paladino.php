<?php

/*
 * =====================================================================
 *  AULA 04 - PALADINO: UM GUERREIRO QUE PODE CURAR
 * =====================================================================
 *
 *  O Paladino:
 *    extends Guerreiro    -> É UM Guerreiro (tem força, golpear(), o soco forte...)
 *    implements PodeCurar -> PODE curar
 *
 *  Curandeiro e Paladino são de famílias DIFERENTES, mas os dois
 *  assinaram o MESMO contrato. Para quem precisa de cura, tanto faz:
 *  os dois sabem curar().
 *
 *  Curiosidade: uma classe só pode ter UM pai (um extends),
 *  mas pode assinar VÁRIOS contratos:
 *    class Paladino extends Guerreiro implements PodeCurar, PodeVoar { ... }
 */

require_once __DIR__ . '/../aula03-heranca/02-Guerreiro.php';
require_once __DIR__ . '/05-PodeCurar.php';

class Paladino extends Guerreiro implements PodeCurar {

    /*
     * Sem __construct: usa o do PAI (Guerreiro), com os 9 dados:
     * nome, vida, classe, habilidades, fraquezas, armadura, arma, montaria, força.
     */

    // O jeito do Paladino de curar é diferente do Curandeiro (e cura menos).
    public function curar(Personagem $aliado): void {
        echo "{$this->nome} impõe as mãos sobre {$aliado->nome}. <br>";
        $aliado->beberPocao(10);
    }
}
