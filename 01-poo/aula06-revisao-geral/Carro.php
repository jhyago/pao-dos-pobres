<?php

require_once 'Veiculo.php';
require_once 'Motor.php';

class Carro extends Veiculo implements PodeAbastecer {

    private int $combustivel = 0;
    private Motor $motor; 

    #[Override]
    public function __construct(string $modelo, Motor $motor) {
        return parent::__construct($modelo);
        $this->motor = $motor;
    }

    public function abastecer(int $litros): void {
        if($litros <= 0) {
            echo "Quantidade inválida!";
            return;
        }

        $this->combustivel += $litros;
        echo "{$this->getModelo()} abasteceu {$litros} litros. Tanque: {$this->combustivel}. <br>";
    }

    public function acelerar(int $quanto = 10): void {
        if($quanto <= 0) {
            echo "Valor inválido para acelerar. <br>";
            return;
        }

        $this->velocidade += $quanto;

        if($this->velocidade > 180) {
            $this->velocidade = 180;
        }
      
        echo "{$this->getModelo()} está a {$this->getVelocidade()} km/h. <br>";
    }

    public function frear(): void {
        $this->velocidade = 0;
        echo "{$this->getModelo()} parou. <br>";
    }

     public function buzinar(): void {
        echo "{$this->getModelo()} está buzinando! Ele é um carro.";
    }

}

$uno = new Carro("Uno");
$uno->acelerar(20);
$uno->acelerar(40);
