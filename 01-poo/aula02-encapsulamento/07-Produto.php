<?php

/*
 * =====================================================================
 *  AULA 02 - CLASSE PRODUTO  (método private)
 * =====================================================================
 *
 *  Enunciado do exercício:
 *  - Crie um método private chamado quantidadeValida(), que aceita só
 *    valores maiores que zero.
 *  - Crie o entrada(int $quantidade) e o saida(int $quantidade), os dois
 *    usando a validação. A saída também recusa quando não há estoque
 *    suficiente.
 *
 *  NOVIDADE: não são só as PROPRIEDADES que podem ser private.
 *  MÉTODOS também! Um método private é um "ajudante interno":
 *  a própria classe usa, mas quem está fora não consegue chamar.
 *
 *  Lembra do problema do arquivo 00-por-que-classes.php?
 *  Aqui os dados e as ações moram juntos, e a quantidade está protegida.
 *
 *  Para ver funcionando: 08-usando-o-Produto.php
 */

class Produto
{
    public string $codigo;
    public string $nome;
    private int $quantidade = 0;   // todo produto começa com estoque zero

    /*
     * MÉTODO PRIVATE: só pode ser usado AQUI DENTRO, com $this.
     * Lá fora da classe, $produto->quantidadeValida(5) daria ERRO.
     *
     * "return $quantidade > 0;" devolve true se for maior que zero,
     * ou false se for zero ou negativo.
     */
    private function quantidadeValida(int $quantidade): bool
    {
        return $quantidade > 0;
    }

    // Coloca produtos no estoque.
    public function entrada(int $quantidade): void
    {
        if (!$this->quantidadeValida($quantidade)) {
            echo "Quantidade inválida: {$quantidade}.<br>";
            return;
        }

        $this->quantidade += $quantidade;
        echo "Entrada de {$quantidade} {$this->nome}. Estoque: {$this->quantidade}.<br>";
    }

    // Tira produtos do estoque.
    public function saida(int $quantidade): void
    {
        // 1ª conferência: a quantidade faz sentido?
        if (!$this->quantidadeValida($quantidade)) {
            echo "Quantidade inválida: {$quantidade}.<br>";
            return;
        }

        // 2ª conferência: tem estoque suficiente?
        if ($quantidade > $this->quantidade) {
            echo "Estoque insuficiente de {$this->nome}. Pedido: {$quantidade}, disponível: {$this->quantidade}.<br>";
            return;
        }

        $this->quantidade -= $quantidade;
        echo "Saída de {$quantidade} {$this->nome}. Estoque: {$this->quantidade}.<br>";
    }

    // GETTER: deixa ler o estoque, mas não mudar diretamente.
    public function getQuantidade(): int
    {
        return $this->quantidade;
    }
}
