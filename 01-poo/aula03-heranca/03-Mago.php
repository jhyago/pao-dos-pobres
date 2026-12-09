<?php

/*
 * =====================================================================
 *  AULA 03 - CLASSE FILHA: MAGO
 * =====================================================================
 *
 *  O Mago É UM Personagem. Herda tudo do pai e acrescenta
 *  ENERGIA e LANÇAR FEITIÇO. Também melhora a POÇÃO do pai.
 *
 *  Repare: o Mago NÃO reescreve o atacar(). Então, quando um mago
 *  usa atacar(), ele usa a versão do PAI (o soquinho de 5 de dano).
 */

require_once '01-Personagem.php';

class Mago extends Personagem {

    /*
     * protected (e não private) de propósito:
     * o MagoTrovao e o Vilao são FILHOS do Mago e precisam
     * usar $this->energia. Com private, eles não enxergariam.
     */
    protected int $energia;

    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, int $energia) {
        // Primeiro o pai guarda o que é de todo personagem...
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas);

        // ...depois guardamos o que é só do mago.
        $this->energia = $energia;
    }

    // Cada feitiço gasta 10 de energia e tira 25 de vida do alvo.
    public function lancarFeitico (Personagem $alvo) {
        // Regra de proteção: sem energia, sem feitiço.
        if($this->energia < 10) {
            echo "{$this->nome} está sem energia! <br>";
            return;   // para o método aqui
        }

        $this->energia -= 10;

        echo "{$this->nome} lança uma bola de fogo em {$alvo->nome}!<br>";
        $alvo->receberDano(25);
    }

    /*
     * SOBRESCRITA usando o PAI.
     * Todo personagem já sabe beberPocao() (veio do Personagem).
     * Mas, quando um MAGO bebe a poção, ele também recupera 10 de energia.
     *
     * parent::beberPocao($cura) faz a parte do pai (curar a vida e avisar),
     * e depois o Mago faz a parte DELE (a energia).
     * Assim não copiamos o código da cura para cá.
     */
    public function beberPocao(int $cura = 20): void {
        parent::beberPocao($cura);

        $this->energia += 10;
        echo "{$this->nome} também recuperou 10 de energia. Agora tem {$this->energia}. <br>";
    }
}
