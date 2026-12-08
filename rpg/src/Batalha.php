<?php

class Batalha {
    const MAXIMO_DE_RODADAS = 10;

    private Equipe $equipeA;
    private Equipe $equipeB;

    public function __construct(Equipe $equipeA, Equipe $equipeB) {
        $this->equipeA = $equipeA;
        $this->equipeB = $equipeB;
    }

    public function lutar(): void {
        echo "<h2>{$this->equipeA->getNome()} contra {$this->equipeB->getNome()}</h2>";

        $rodada = 1;

        while($this->equipeA->temVivos() && $this->equipeB->temVivos() && $rodada <= self::MAXIMO_DE_RODADAS){
            echo "<h3>Rodada {$rodada}</h3>";

            $atacantesA = $this->equipeA->getVivos();
            $atacantesB = $this->equipeB->getVivos();

            $this->turno($atacantesA, $this->equipeA, $this->equipeB, $rodada);
            $this->turno($atacantesB, $this->equipeB, $this->equipeA, $rodada);

            $rodada++;
        }
    }

    private function turno(array $atacantes, Equipe $aliados, Equipe $inimigos, int $rodadas): void {
        foreach($atacantes as $atacante) {
            try {
                $this->agir($atacante, $aliados, $inimigos, $rodadas);
            } catch (PersonagemDerrotadoException $erro) {
                echo $erro->getMessage();
            }
        }
    }

    private function agir(Personagem $atacante, Equipe $aliados, Equipe $inimigos, int $rodadas) {
        if(!$atacante->estaVivo()) {
            throw new PersonagemDerrotadoException("{$atacante->getNome()} está morto.");
        }

        $alvo = $inimigos->primeiroVivo();

        if($alvo == null) {
            return;
        }

        $atacante->atacar($alvo);
    }

    public function anunciarResultado(): void {
        echo "<h2>Fim da batalha</h2>";

        if(!$this->equipeB->temVivos()) {
            echo "Vitória da equipe {$this->equipeA->getNome()}! <br>";
        } elseif (!$this->equipeA->temVivos()) {
            echo "Vitória da equipe {$this->equipeB->getNome()}! <br>";
        } else {
            echo "Acabaram as rodadas e as duas equipes continuam de pé: empate! <br>";
        }
    }
}