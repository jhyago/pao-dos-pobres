<?php

/*
 * =====================================================================
 *  AULA 03 - SOBRESCRITA USANDO O PAI: VILÃO
 * =====================================================================
 *
 *  O Vilão É UM Mago (que É UM Personagem). Ele tem uma ARMADURA
 *  mágica que diminui todo dano que recebe.
 *
 *  Aqui aprendemos a sobrescrever um método SEM jogar fora o do pai:
 *  o Vilão faz a parte DELE (descontar a armadura) e depois
 *  pede para o pai fazer o resto (tirar a vida e avisar).
 */

require_once "03-Mago.php";

class Vilao extends Mago {

    // private: só o Vilão mexe na própria armadura.
    private int $armadura;

    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, int $energia, int $armadura) {
        // Repassa para o Mago, que repassa para o Personagem.
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas, $energia);

        $this->armadura = $armadura;
    }

    /*
     * SOBRESCRITA de receberDano(), que veio do Personagem.
     *
     * Teste de mesa (armadura = 30):
     *   recebe 25 de dano -> 25 - 30 = -5 -> menor que 1, vira 1
     *   recebe 50 de dano -> 50 - 30 = 20 -> perde 20
     *
     * Repare que NINGUÉM precisa saber disso: quem ataca continua
     * chamando $alvo->receberDano(...) do mesmo jeito.
     * O próprio objeto decide COMO reagir. Isso é muito poderoso!
     */
    public function receberDano(int $dano): void {
        $danoReal = $dano - $this->armadura;

        // O vilão sempre perde pelo menos 1 de vida (senão seria invencível).
        if($danoReal < 1) {
            $danoReal = 1;
        }

        echo "A armadura de {$this->nome} segura {$this->armadura} de dano. <br>";

        /*
         * parent::receberDano(...) chama a versão do PAI.
         * Assim reaproveitamos a conta da vida e a mensagem de "derrotado",
         * sem copiar aquele código para cá.
         *
         * CUIDADO: se escrevêssemos $this->receberDano($danoReal),
         * o método chamaria ELE MESMO para sempre (loop infinito)!
         */
        parent::receberDano($danoReal);
    }
}
