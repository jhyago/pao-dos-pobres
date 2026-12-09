<?php

require_once "Veiculo.php";

class Moto extends Veiculo {

    #[Override]
    public function __construct(string $modelo){
        return parent::__construct($modelo);
    }

    public function empinar(): void {
        echo "{$this->getModelo()} está empinando! <br>";
    }

    public function buzinar(): void {
        echo "{$this->getModelo()} está buzinando! Ele é uma moto.";
    }
}