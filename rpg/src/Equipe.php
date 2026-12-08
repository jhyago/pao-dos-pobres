<?php

class Equipe {
    const MAXIMO_DE_MEMBROS = 4;

    private string $nome;

    private array $membros = [];

    public function __construct(string $nome) {
        $this->nome = $nome;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function adicionar(Personagem $membro): void {
        if(count($this->membros) >= self::MAXIMO_DE_MEMBROS) {
            throw new InvalidArgumentException("A equipe está cheia.");
        }

        $this->membros[] = $membro;
    }

    public function getMembros(): array {
        return $this->membros;
    }

    //getVivos - Devolve só quem ainda está de pé.
    public function getVivos(): array {
        $vivos = [];

        foreach($this->membros as $membro) {
            if($membro->estaVivo()){
                $vivos[] = $membro;
            }
        }

        return $vivos;
    }

    //Personagem que está mais ferido. Quem tem MENOS VIDA
    public function maisFerido(): Personagem {
        $maisFerido = null;

        foreach($this->getVivos() as $membro) {
            if($maisFerido === null || $membro->getVida() < $maisFerido->getVida()) {
                $maisFerido = $membro;
            }
        }

        return $maisFerido;
    }

    public function apresentar(): void {
        echo "<h3>Equipe {$this->nome} </h3>";

        foreach($this->membros as $membro){
            $membro->apresentar();
        }
    }

    public function temVivos(): bool {
        return count($this->getVivos()) > 0;
    }

    public function primeiroVivo(): ?Personagem {
        $vivos = $this->getVivos();

        return $vivos[0] ?? null;
    }
}