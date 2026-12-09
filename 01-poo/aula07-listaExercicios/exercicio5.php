<?php


/**
 * Enunciado: 
 * 
 * - crie Pessoa (nome e idade protected, método apresentar()). 
 * - Crie Aluno extends Pessoa (com turma) e Professor extends Pessoa (com disciplina). 
 * - Cada filha chama parent::__construct e reaproveita o apresentar() do pai com parent::apresentar() antes de dizer a sua parte.
 *  */

class Pessoa {
    protected string $nome;
    protected int $idade;

    public function __construct(string $nome, int $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function apresentar(): void {
        echo "Oi, eu sou {$this->nome} e tenho {$this->idade} anos. <br>";
    }
}

class Aluno extends Pessoa {
    private string $turma;

    #[Override]
    public function __construct(string $nome, int $idade, string $turma) {
        parent::__construct($nome, $idade);
        $this->turma = $turma;
    }

    public function apresentar(): void {
        parent::apresentar();
        echo "E estou na turma {$this->turma}.";
    }
}