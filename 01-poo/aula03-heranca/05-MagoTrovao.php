<?php

/*
 * =====================================================================
 *  AULA 03 - HERANÇA EM VÁRIOS NÍVEIS: MAGO DO TROVÃO
 * =====================================================================
 *
 *  A herança pode continuar, como numa árvore genealógica:
 *
 *      Personagem      (avô)
 *          |
 *         Mago         (pai)
 *          |
 *      MagoTrovao      (neto)
 *
 *  O MagoTrovao herda TUDO do Mago (energia, lancarFeitico, a poção que recupera energia)
 *  e, por tabela, TUDO do Personagem (nome, vida, apresentar, atacar...).
 *  E ainda acrescenta o lancaRaio().
 *
 *  "O MagoTrovao É UM Mago"       -> faz sentido.
 *  "O MagoTrovao É UM Personagem" -> também faz sentido!
 */

// O pai agora é o Mago, então trazemos o arquivo do Mago.
// (O 03-Mago.php já traz o 01-Personagem.php para nós.)
require_once "03-Mago.php";

class MagoTrovao extends Mago {

    /*
     * Este construtor só repassa tudo para o pai (Mago), sem fazer
     * mais nada. Quando é assim, ele nem precisaria existir:
     * se a filha não tem construtor, o PHP usa o construtor do pai.
     * Deixamos aqui para mostrar o caminho: MagoTrovao -> Mago -> Personagem.
     */
    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, int $energia){
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas, $energia);
    }

    /*
     * $this->energia foi criada no Mago (protected), por isso o neto enxerga.
     * $this->nome foi criada no Personagem (protected), e o neto também enxerga.
     *
     * DESAFIO: este método é quase igual ao lancarFeitico() do Mago.
     * Como poderíamos evitar repetir a conferência de energia?
     */
    public function lancaRaio(Personagem $alvo) {
        if($this->energia < 10) {
            echo "{$this->nome} está sem energia! <br>";
            return;
        }

        $this->energia -= 10;

        echo "{$this->nome} lança um raio em {$alvo->nome}!<br>";
        $alvo->receberDano(25);
    }
}
