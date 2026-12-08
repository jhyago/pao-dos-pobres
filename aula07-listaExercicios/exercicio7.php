<?php

/*
Enunciado: 

- Crie a interface MeioDePagamento com pagar(float $valor).
- Implemente Pix, Cartao (recebe o número de parcelas no construtor e mostra o valor de cada parcela) e Boleto. 
- Crie a função finalizarCompra(MeioDePagamento $meio, float $valor). 
- Crie uma classe Fiado sem implements e tente passá-la para a função.
*/

interface MeiodePagamento {
    public function pagar(float $valor): void;
}

class Pix implements MeiodePagamento {
    public function pagar (float $valor): void {
        echo "Pagou R$ {$valor} no Pix, na hora! <br>";
    }
}

class Cartao implements MeiodePagamento {
    private int $parcelas;

    public function __construct(int $parcelas) {
        $this->parcelas = $parcelas;
    }

    public function pagar(float $valor): void {
        $parcela = $valor / $this->parcelas;
        echo "Pagou R$ {$valor} no cartão em {$this->parcelas}x de R$ {$parcela}. <br>";
    }
}

class Boleto implements MeiodePagamento {
    public function pagar (float $valor): void {
        echo "Boleto de R$ {$valor} gerado. Pague em até 2 dias úteis! <br>";
    }
}

function finalizarCompra(MeiodePagamento $meio, float $valor): void {
    echo "Finalizando a compra... <br>";
    $meio->pagar($valor);
}

finalizarCompra(new Pix(), 50);
finalizarCompra(new Cartao(3), 60);
finalizarCompra(new Boleto(), 500);