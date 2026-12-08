<?php

/*
 * =====================================================================
 *  AULA 03 - HERANÇA: A CLASSE PAI "PERSONAGEM"
 * =====================================================================
 *
 *  O PROBLEMA:
 *  Num jogo temos Guerreiro, Mago, Arqueiro... TODOS eles têm nome,
 *  vida, classe, habilidades e fraquezas. TODOS sabem se apresentar,
 *  atacar e receber dano.
 *  Vamos copiar e colar esse código em cada classe? Não!
 *  Se um dia mudar a regra do dano, teríamos que mudar em TODAS.
 *
 *  A SOLUÇÃO: HERANÇA.
 *  Escrevemos o que é COMUM uma vez só, numa classe PAI (Personagem).
 *  As classes FILHAS (Guerreiro, Mago...) HERDAM tudo isso de graça
 *  e só acrescentam o que é DELAS.
 *
 *  Como na família: o filho herda características dos pais
 *  (a cor dos olhos, o sobrenome), mas também tem as suas próprias.
 *
 *  TESTE DO "É UM":
 *  Só use herança quando a frase "Filho É UM Pai" fizer sentido.
 *    "O Guerreiro É UM Personagem"  -> faz sentido, pode herdar.
 *    "A Espada É UM Personagem"     -> não faz sentido, NÃO herde.
 *
 *  Esta classe sozinha não mostra nada. Siga os arquivos na ordem
 *  e rode o 07-Arena.php no navegador para ver todos lutando.
 */

class Personagem {

    /*
     * NOVIDADE: "protected" (protegido).
     *
     * Agora temos 3 níveis de visibilidade:
     *
     *   public    -> PORTA ABERTA: qualquer um mexe, de qualquer lugar.
     *   protected -> PORTA DA FAMÍLIA: só a própria classe e as classes
     *                FILHAS (e netas...) mexem. Quem está fora, não.
     *   private   -> PORTA TRANCADA: SÓ a própria classe mexe.
     *                Nem as filhas conseguem!
     *
     * Usamos protected aqui porque o Guerreiro, o Mago e o Arqueiro
     * PRECISAM usar $this->nome e $this->vida dentro dos seus métodos.
     * Se fosse private, as filhas não enxergariam essas propriedades.
     */
    protected string $nome;
    protected int $vida;
    protected string $classe;
    protected string $habilidades;
    protected string $fraquezas;

    // Construtor do PAI: prepara o que TODO personagem tem.
    // As filhas vão chamar este construtor com parent::__construct(...).
    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas) {
        $this->nome = $nome;
        $this->vida = $vida;
        $this->classe = $classe;
        $this->habilidades = $habilidades;
        $this->fraquezas = $fraquezas;
    }

    /*
     * MÉTODOS HERDADOS:
     * Guerreiro, Mago, Arqueiro, MagoTrovao e Vilao vão ter estes
     * 4 métodos SEM escrever nenhuma linha a mais.
     */

    public function apresentar(): void {
        echo "{$this->nome} entra na arena com {$this->vida} de vida.<br>";
    }

    public function receberDano(int $dano): void {
        $this->vida -= $dano;   // vida = vida - dano

        if($this->vida <= 0) {
            echo "{$this->nome} foi derrotado.<br>";
        } else {
            echo "{$this->nome} perdeu {$dano} de vida. Restam {$this->vida}. <br>";
        }
    }

    /*
     * "Personagem $alvo" quer dizer: este método só aceita um PERSONAGEM.
     * E como o Guerreiro É UM Personagem, o Mago É UM Personagem...
     * podemos atacar QUALQUER um deles! O PHP aceita todas as filhas.
     *
     * Curiosidade: $alvo->nome é protected, mas aqui funciona.
     * Por quê? Porque estamos DENTRO da família Personagem,
     * e o alvo também é da família.
     */
    public function atacar(Personagem $alvo): void {
        echo "{$this->nome} dá um soco em {$alvo->nome}. <br>";

        // Um objeto pode chamar método de OUTRO objeto:
        // aqui quem ataca manda o alvo receber 5 de dano.
        $alvo->receberDano(5);
    }

    /*
     * PARÂMETRO COM VALOR PADRÃO:  int $cura = 20
     * Se ninguém disser quanto curar, cura 20.
     *   $thor->beberPocao();     -> cura 20
     *   $thor->beberPocao(50);   -> cura 50
     *
     * Este método mora no PAI de propósito: assim TODO personagem pode
     * ser curado. Na aula 04, o Curandeiro e o Paladino vão usar isso
     * para curar qualquer aliado.
     */
    public function beberPocao(int $cura = 20): void {
        $this->vida += $cura;
        echo "{$this->nome} bebeu uma poção e recuperou {$cura}. Agora tem {$this->vida}. <br>";
    }

    public function __toString(): string {
        return "{$this->nome} ({$this->classe}) - vida {$this->vida}";
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function getVida(): int {
        return $this->vida;
    }

    public function estaVivo(): bool {
        return $this->vida > 0;
    }
}
