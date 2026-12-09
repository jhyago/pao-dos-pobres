<?php

/*
 * =====================================================================
 *  AULA 01 - CLASSE LIVRO
 * =====================================================================
 *
 *  O QUE É UMA CLASSE?
 *  É um MOLDE, uma "receita". Pense na FORMA de bolo:
 *  a forma não é o bolo, mas com ela fazemos quantos bolos quisermos.
 *
 *  - A classe Livro é a forma.
 *  - Cada livro que criarmos com "new Livro(...)" é um bolo,
 *    que chamamos de OBJETO ou INSTÂNCIA.
 *
 *  Uma classe tem duas partes:
 *  1) PROPRIEDADES (ou atributos): o que o objeto TEM.
 *     Ex.: um livro TEM título, autor, número de páginas...
 *  2) MÉTODOS: o que o objeto FAZ.
 *     Ex.: um livro pode ser ABERTO, podemos AVANÇAR páginas...
 *
 *  Regra de nome: o nome da classe começa com letra MAIÚSCULA (Livro),
 *  e o arquivo costuma ter o mesmo nome da classe (Livro.php).
 *  Aqui colocamos um número na frente (01-Livro.php) só para mostrar
 *  a ORDEM de estudo. Em projetos de verdade, seria só Livro.php.
 *
 *  Este arquivo só DESCREVE a classe. Para ver funcionando,
 *  abra o próximo passo: 02-usando-o-Livro.php
 */

class Livro
{
    /*
     * ---------------- PROPRIEDADES (o que o livro TEM) ----------------
     *
     * Formato:  visibilidade  tipo  $nome;
     *
     * "public" quer dizer ABERTO: qualquer parte do código pode ler e
     * mudar essa informação. (Na aula 02 vamos ver o "private".)
     *
     * Tipos que usamos aqui:
     *   string -> texto           ("Dom Casmurro")
     *   int    -> número inteiro  (256)
     *   bool   -> verdadeiro ou falso (true / false)
     */
    public string $titulo;
    public string $autor;
    public int $nrPaginas;
    public int $anoPublicacao;

    // Podemos dar um VALOR INICIAL. Todo livro começa fechado,
    // ainda não lido e na página 1.
    public bool $lido = false;
    public bool $aberto = false;
    public int $paginaAtual = 1;

    /*
     * ---------------- CONSTRUTOR ----------------
     *
     * O __construct (com DOIS sublinhados no começo) é um método especial.
     * Ele roda SOZINHO, automaticamente, no momento em que fazemos:
     *
     *     $livro = new Livro("Dom Casmurro", "Machado de Assis", 256);
     *
     * Serve para o objeto já "nascer" com as informações obrigatórias.
     * Sem ele, poderíamos criar um livro sem título, o que não faz sentido.
     */
    public function __construct(string $titulo, string $autor, int $paginas)
    {
        /*
         * O QUE É O $this?
         * $this quer dizer "ESTE objeto aqui", "eu mesmo".
         *
         * $this->titulo -> a propriedade titulo DESTE livro
         * $titulo       -> o valor que chegou entre parênteses
         *
         * Lemos assim: "o título DESTE livro recebe o título que chegou".
         *
         * A setinha -> serve para acessar algo DE DENTRO do objeto.
         */
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->nrPaginas = $paginas;
    }

    /*
     * ---------------- MÉTODOS (o que o livro FAZ) ----------------
     *
     * Método é uma função que mora DENTRO da classe.
     */

    // Abre o livro: muda a propriedade "aberto" para verdadeiro.
    public function abrir()
    {
        $this->aberto = true;

        // Dentro de aspas duplas, o PHP troca {$this->titulo} pelo valor real.
        // O <br> é a "quebra de linha" do navegador (HTML).
        echo "O livro {$this->titulo} foi aberto.<br>";
    }

    // Avança algumas páginas. O número de páginas chega entre parênteses.
    public function avancar(int $quantas)
    {
        /*
         * O += quer dizer "SOMA e GUARDA no mesmo lugar".
         * É o mesmo que escrever:
         *     $this->paginaAtual = $this->paginaAtual + $quantas;
         *
         * Teste de mesa (simulando no papel):
         *   paginaAtual começa em 1
         *   avancar(2) -> 1 + 2 = 3   -> paginaAtual agora é 3
         *   avancar(5) -> 3 + 5 = 8   -> paginaAtual agora é 8
         *
         * Repare: o objeto LEMBRA onde parou. Cada livro tem a sua página.
         */
        $this->paginaAtual += $quantas;

        echo "{$this->titulo}: você está na página {$this->paginaAtual}.<br>";
    }
}
