<?php 

class Pocao {
    const CURA_MINIMA = 1;
    const CURA_MAXIMA = 100;

    private string $nome;
    private int $cura;

    public function __construct(string $nome, int $cura) {
        if($cura < self::CURA_MINIMA || $cura > self::CURA_MAXIMA) {
            throw new InvalidArgumentException("A cura precisa estar entre 1 e 100. <br>");
        }

        $this->nome = $nome;
        $this->cura = $cura;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function getCura(): int {
        return $this->cura;
    }
}