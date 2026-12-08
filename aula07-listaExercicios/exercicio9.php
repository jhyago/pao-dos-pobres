<?php

/*

Enunciado: 

- Crie Bateria (carga de 0 a 100, começa em 100, com getCarga(), gastar() e carregar(), sem passar de 100 nem ficar abaixo de 0). 

- Crie Celular com modelo e uma Bateria recebida no construtor. 

- Faça usar($minutos) (gasta 1% por minuto; se estiver sem bateria, avisa e sai), carregar().

Comece com uma bateria de 30%.

*/

class Bateria {
    private int $carga;

    public function __construct (int $carga = 100) {
        $this->carga = $carga;
    }

    public function getCarga(): int {
        return $this->carga;
    }

    public function gastar(int $quanto): void {
        $this->carga -= $quanto;
        if($this->carga < 0) {
            $this->carga = 0;
        }
    }

    public function carregar(int $quanto): void {
        $this->carga += $quanto;
        if($this->carga > 100){ 
            $this->carga = 100;
        }
    }
}

class Celular {
    private string $modelo;
    private Bateria $bateria;

    public function __construct(string $modelo, Bateria $bateria){
        $this->modelo = $modelo;
        $this->bateria = $bateria;
    }

    public function usar (int $minutos): void {
        if($this->bateria->getCarga() <= 0) {
            echo "Celular está sem bateria. <br>";
            return;
        }

        $this->bateria->gastar($minutos);
        echo "Celular usado por {$minutos} minutos. Gastou {$minutos} de carga. <br>";
    }

    public function carregar (int $quanto): void {
        $this->bateria->carregar($quanto);
        echo "Celular carregou.Bateria está em {$this->bateria->getCarga()}%. <br>";
    }
}

$celular = new Celular("Galaxy", new Bateria(30));

$celular->usar(20);