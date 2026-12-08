<?php

/**
 * Enunciado: 
 * 
 * - crie Aluno com nome e nota private.
 * - O construtor recebe só o nome (nota começa em 0). 
 * - Faça setNota() que só aceita de 0 a 10 (senão: “Nota inválida para X.”). 
 * - Faça getSituacao(): nota 7 ou mais = “Aprovado”, senão “Recuperação”. 
 * - Faça exibir(). 
 * - Teste: Ana 8.5, Bia 5, e depois tente dar 11 para a Ana.
 */


class Aluno {
    private string $nome;
    private float $nota = 0;

    public function __construct(string $nome) {
        $this->nome = $nome;
    }

    public function setNota(float $nota): void {
        if($nota < 0 || $nota > 10) {
            echo "Nota inválida para {$this->nome}. <br>";
            return;
        }

        $this->nota = $nota;
    }

    public function getSituacao(): string {
        if($this->nota >= 7) {
            return 'Aprovado';
        } 

        return 'Recuperação';
    }

    public function exibir(): void {
        echo "{$this->nome}: nota {$this->nota} - {$this->getSituacao()}. <br>";
    }
}

$ana = new Aluno("Ana");
$bia = new Aluno("Bia");

$ana->setNota(8.5);
$bia->setNota(5);
$ana->setNota(11);

$ana->exibir();
$bia->exibir();