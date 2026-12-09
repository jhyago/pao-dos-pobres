<?php

/*
Enunciado: 

- Crie a exceção própria EstoqueInsuficienteException (extends Exception). 
- Crie Lanche com nome e estoque (o construtor lança InvalidArgumentException se o estoque for negativo). 
- O método vender($quantidade) lança InvalidArgumentException se a quantidade for 0 ou negativa e EstoqueInsuficienteException se pedirem mais do que há. 

- Com 10 pães de queijo, processe os pedidos [3, 4, 5, -1, 3] num foreach, com try/catch dentro do laço, para a cantina não fechar no primeiro erro. Capture primeiro a exceção específica, depois a geral.

*/

class EstoqueInsuficienteExcepction extends Exception {}

class Lanche {
    private string $nome;
    private int $estoque;

    public function __consctruct(string $nome, $estoque) {
        if($estoque < 0) {
            throw new InvalidArgumentException("O estoque inicial não pode ser menor do que zero.");
        }

        $this->nome = $nome;
        $this->estoque = $estoque;
    }

    public function vender(int $quantidade): void {
        if($quantidade <= 0){
            throw new InvalidArgumentException("A quantidade precisa ser maior do que zero.");
        }

        if($quantidade > $this->estoque) {
            throw new EstoqueInsuficienteExcepction("Só restam {$this->estoque} unidades.");
        }

        $this->estoque -= $quantidade;
    }
}

$pao = new Lanche("Pão de Queijo", 10);

$pedidos = [3, 4, 5, -1, 3];

foreach($pedidos as $pedido){
    try {
        $pao->vender($pedido);
    } catch (EstoqueInsuficienteExcepction $erro){
        echo "Cantina avisa: " . $erro->getMessage();
    } catch (InvalidArgumentException $erro){
        echo "Pedido inválido: " . $erro->getMessage();
    }
}