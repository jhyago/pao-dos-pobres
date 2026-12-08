<?php

class Motor {
    private int $potencia;

    public function __construct($potencia) {
        $this->potencia = $potencia;
    }

    public function getPotencia(): int {
        return $this->potencia;
    }
}