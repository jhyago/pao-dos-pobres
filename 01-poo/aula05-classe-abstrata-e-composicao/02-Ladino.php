<?php

/*
 * =====================================================================
 *  AULA 05 - LADINO: COMPLETANDO A CLASSE ABSTRATA
 * =====================================================================
 *
 *  O Ladino É UM Herói. Ele herda a regra do usarEspecial() pronta,
 *  e só precisa escrever o que faltava: o SEU golpe especial.
 *
 *  Se o Ladino NÃO escrever o golpeEspecial(), o PHP dá erro:
 *  a classe ficaria incompleta, como o pai.
 */

require_once __DIR__ . '/01-Heroi.php';

class Ladino extends Heroi {

    /*
     * #[Override] é uma "etiqueta" (atributo) que avisa:
     * "este método está substituindo/completando um método do pai".
     * Se o nome estiver errado (ex.: golpeEspecal), o PHP 8.3 ou mais novo
     * avisa o erro. No PHP 8.2 do XAMPP ela é só um lembrete para quem lê.
     */
    #[Override]
    protected function golpeEspecial(Personagem $alvo): void {
        echo "{$this->nome} some nas sombras e ataca {$alvo->nome} pelas costas! <br>";
        $alvo->receberDano(40);
    }
}
