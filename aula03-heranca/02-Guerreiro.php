<?php

/*
 * =====================================================================
 *  AULA 03 - CLASSE FILHA: GUERREIRO
 * =====================================================================
 *
 *  O Guerreiro É UM Personagem: herda nome, vida, apresentar(),
 *  receberDano()... e acrescenta o que é só dele (armadura, força...).
 */

/*
 * Para herdar de Personagem, o PHP precisa CONHECER essa classe.
 * Por isso trazemos o arquivo do pai antes de tudo.
 */
require_once '01-Personagem.php';

/*
 * "extends" = "estende", "é uma continuação de".
 * Lemos: "a classe Guerreiro ESTENDE a classe Personagem".
 *   Personagem -> classe PAI   (ou superclasse)
 *   Guerreiro  -> classe FILHA (ou subclasse)
 */
class Guerreiro extends Personagem {

    // Propriedades que SÓ o guerreiro tem (o Mago não tem armadura).
    protected string $armadura;
    protected string $arma;
    protected string $montaria;
    protected int $forca;

    /*
     * O construtor da filha recebe TUDO: o que é do pai (os 5 primeiros)
     * e o que é dela (os 4 últimos).
     */
    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, string $armadura, string $arma, string $montaria, int $forca) {
        /*
         * parent:: = "lá no PAI".
         * parent::__construct(...) chama o construtor do Personagem,
         * para ele guardar nome, vida, classe, habilidades e fraquezas.
         *
         * Assim não repetimos aquelas 5 linhas de $this->... = ...;
         * Se esquecermos esta linha, o nome e a vida ficam VAZIOS!
         */
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas);

        // Agora sim, guardamos o que é só do guerreiro.
        $this->armadura = $armadura;
        $this->arma = $arma;
        $this->montaria = $montaria;
        $this->forca = $forca;
    }

    /*
     * MÉTODO NOVO: só o guerreiro sabe golpear.
     * $this->nome veio do PAI, e funciona porque é protected.
     * O dano é a FORÇA deste guerreiro.
     */
    public function golpear(Personagem $alvo): void {
        echo "{$this->nome} golpeia o {$alvo->classe} {$alvo->nome}! <br>";

        $alvo->receberDano($this->forca);
    }

    /*
     * SOBRESCRITA (em inglês: override).
     *
     * O Personagem JÁ TEM um atacar() que dá 5 de dano.
     * Aqui escrevemos um atacar() com o MESMO NOME e os MESMOS parâmetros.
     * Resultado: quando um GUERREIRO ataca, vale ESTA versão (10 de dano).
     * Os outros personagens continuam usando a versão do pai.
     *
     * É como uma receita de família que o filho adaptou do jeito dele.
     */
    public function atacar(Personagem $alvo): void {
        echo "{$this->nome} golpeia {$alvo->nome} com um soco MUITO forte! <br>";
        $alvo->receberDano(10);
    }
}
