<?php

/*
 * =====================================================================
 *  AULA 05 - CLASSE ABSTRATA: "HERÓI"
 * =====================================================================
 *
 *  Todo herói tem UM golpe especial por batalha. A REGRA é igual para
 *  todos ("só pode usar uma vez"), mas o GOLPE é diferente para cada um:
 *  o Ladino ataca pelas costas, o Bardo toca uma música ensurdecedora...
 *
 *  Como dizer: "a regra eu já escrevi, mas o golpe cada filho escreve"?
 *  Com uma CLASSE ABSTRATA.
 *
 *  "abstract" = abstrato, incompleto, uma IDEIA.
 *  Existe "herói" solto por aí? Não! Existe um Ladino, um Bardo...
 *  "Herói" é só a ideia que junta todos eles.
 *
 *  Uma classe abstrata:
 *  - NÃO pode virar objeto:  new Heroi(...)  dá ERRO;
 *  - serve só para ser PAI de outras classes;
 *  - pode ter propriedades e métodos COM código (como uma classe normal);
 *  - pode ter métodos ABSTRATOS: só o nome, sem código.
 *    Toda filha é OBRIGADA a escrever esses métodos.
 *
 *  INTERFACE x CLASSE ABSTRATA:
 *    Interface (aula 04)  -> só o CONTRATO, nenhum código pronto.
 *    Classe abstrata      -> uma parte PRONTA (a regra) + uma parte
 *                            que cada filha completa (o golpe).
 */

// __DIR__ = a pasta deste arquivo (veja a explicação na aula 04, 05-PodeCurar.php).
require_once __DIR__ . '/../aula03-heranca/01-Personagem.php';

// Uma classe abstrata também pode herdar: o Herói É UM Personagem.
abstract class Heroi extends Personagem {

    // Todo herói começa com 1 golpe especial.
    protected int $especiais = 1;

    /*
     * PARTE PRONTA: a REGRA, que vale para todos os heróis.
     * As filhas herdam este método e não precisam reescrever.
     */
    public function usarEspecial(Personagem $alvo): void {
        if($this->especiais <= 0) {
            echo "{$this->nome} já usou o golpe especial! <br>";
            return;
        }

        $this->especiais--;

        // Aqui o Herói chama um método que ELE MESMO não sabe fazer...
        // quem escreve o golpeEspecial() é cada filha!
        $this->golpeEspecial($alvo);
    }

    /*
     * MÉTODO ABSTRATO: só a "promessa", sem { } e sem código.
     * Lemos: "todo herói VAI TER um golpeEspecial(), mas cada um faz o seu".
     *
     * É protected para que ninguém de fora chame o golpe direto, pulando
     * a regra. Lá fora, só dá para usar o especial pelo usarEspecial().
     */
    abstract protected function golpeEspecial(Personagem $alvo): void;
}
