<?php

/*
 * =====================================================================
 *  AULA 05 - COMPOSIÇÃO: A CLASSE "ARMA"
 * =====================================================================
 *
 *  Até agora, para dar algo a um personagem, a gente usava HERANÇA.
 *  Mas pense: uma Espada É UM Personagem? Não!
 *  O Cavaleiro TEM UMA espada. E ele pode TROCAR de espada por um machado.
 *
 *  Isso se chama COMPOSIÇÃO: um objeto GUARDA outro objeto dentro dele,
 *  numa propriedade. Como montar um boneco com peças que se encaixam.
 *
 *    Herança    -> "É UM"    O Cavaleiro É UM Herói.
 *    Composição -> "TEM UM"  O Cavaleiro TEM UMA Arma.
 *
 *  A Arma é uma classe simples e independente: não herda de ninguém.
 *  Repare que ela usa o que vimos na aula 02 (private + getters).
 */

class Arma {
    // private: ninguém muda o dano da arma "na mão" depois de criada.
    private string $nome;
    private int $dano;

    public function __construct(string $nome, int $dano) {

        if($dano <= 0) {
            throw new InvalidArgumentException("O dano da arma precisa ser maior que zero.");
        }

        if($dano > 100) {
            throw new InvalidArgumentException("O dano máximo de uma arma é 100.");
        }
    
        $this->nome = $nome;
        $this->dano = $dano;
    }

    // GETTERS: quem tiver a arma pode PERGUNTAR o nome e o dano.
    public function getNome(): string {
        return $this->nome;
    }

    public function getDano(): int {
        return $this->dano;
    }

    public function __toString(): string {
        return "{$this->nome} (dano {$this->dano})";
    }
}
