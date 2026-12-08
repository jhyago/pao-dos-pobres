<?php

/*
 * =====================================================================
 *  AULA 05 - CAVALEIRO: TUDO JUNTO (herança + abstrata + composição)
 * =====================================================================
 *
 *  O Cavaleiro:
 *    extends Heroi  -> É UM Herói (então também É UM Personagem)
 *    private Arma   -> TEM UMA Arma (composição)
 *
 *  O dano dele não fica "fixo" no código: depende da arma que ele
 *  estiver segurando. Trocou a arma, mudou o dano!
 */

require_once __DIR__ . '/01-Heroi.php';
require_once __DIR__ . '/05-Arma.php';

class Cavaleiro extends Heroi {

    /*
     * COMPOSIÇÃO: o TIPO da propriedade é uma CLASSE (Arma),
     * e não um texto ou número. Aqui dentro mora um OBJETO inteiro.
     */
    private Arma $arma;

    // O último dado é um OBJETO Arma, criado antes com new Arma(...).
    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, Arma $arma) {
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas);
        $this->arma = $arma;
    }

    // Trocar a peça: o cavaleiro larga uma arma e pega outra.
    public function equipar(Arma $arma): void {
        $this->arma = $arma;
        echo "{$this->nome} agora empunha {$arma->getNome()}. <br>";
    }

    /*
     * SOBRESCRITA do atacar() do Personagem.
     *
     * Repare na setinha DUPLA:  $this->arma->getNome()
     * Lemos da esquerda para a direita:
     *   $this        -> este cavaleiro
     *   ->arma       -> a arma DELE
     *   ->getNome()  -> o nome DA ARMA
     *
     * O cavaleiro não sabe quanto dano dá: ele PERGUNTA para a arma.
     */
    #[Override]
    public function atacar(Personagem $alvo): void {
        if($this->vida <= 0) {
            throw new PersonagemDerrotadoExcepction("{$this->nome} foi derrotado. Morto não fala! <br>");
        }
        echo "{$this->nome} ataca {$alvo->nome} com {$this->arma->getNome()}! <br>";
        $alvo->receberDano($this->arma->getDano());
    }

    // Completando o Heroi (abstrata): o especial do cavaleiro é o dobro do dano da arma.
    #[Override]
    protected function golpeEspecial(Personagem $alvo): void {
        $dano = $this->arma->getDano() * 2;
        echo "{$this->nome} gira {$this->arma->getNome()} com toda a força! <br>";
        $alvo->receberDano($dano);
    }
}
