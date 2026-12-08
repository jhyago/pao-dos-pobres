<?php

abstract class Veiculo {
    protected string $modelo;
    protected int $velocidade = 0;

      public function __construct(string $modelo) {
        $this->modelo = $modelo;
    }

    public function acelerar(int $quanto = 10): void {
        $this->velocidade += $quanto;

        echo "{$this->modelo} está a {$this->velocidade} km/h. <br>";
    }

    abstract public function buzinar(): void;

    public function getModelo(): string {
        return $this->modelo;
    }

    public function getVelocidade(): int {
        return $this->velocidade;
    }
}