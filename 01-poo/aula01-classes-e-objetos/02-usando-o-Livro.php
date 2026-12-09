<?php

/*
 * =====================================================================
 *  AULA 01 - PASSO 02: USANDO A CLASSE LIVRO
 * =====================================================================
 *
 *  COMO RODAR:
 *  1) Abra o XAMPP e ligue o Apache.
 *  2) No navegador, acesse:
 *     http://localhost/pao-dos-pobres/aula01-classes-e-objetos/
 *  3) Clique neste arquivo.
 *
 *  O arquivo 01-Livro.php só DESCREVE a classe (o molde).
 *  Sozinho, ele não mostra nada na tela.
 *  É AQUI que criamos os objetos e mandamos eles agirem.
 */

/*
 * require_once = "traga o código daquele arquivo para cá".
 * O "_once" garante que o arquivo seja carregado UMA vez só,
 * mesmo que a gente peça de novo sem querer.
 */
require_once '01-Livro.php';

// Garante que os acentos apareçam certinho no navegador.
echo '<meta charset="UTF-8">';


/* ---------------------------------------------------------------------
 *  EXEMPLO 1 - Criando um objeto (instância) da classe Livro
 * ---------------------------------------------------------------------
 *
 *  "new" = CRIE um objeto novo a partir da classe (do molde).
 *  Como a classe Livro tem construtor, somos OBRIGADOS a passar
 *  título, autor e páginas, NESSA ORDEM.
 */
echo '<h2>Exemplo 1 - Livro</h2>';

$livro1 = new Livro('A Montanha Mágica', 'Thomas Mann', 763);

// Chamando métodos: objeto -> método()
$livro1->abrir();
$livro1->avancar(10);   // página 1 + 10 = 11
$livro1->avancar(5);    // página 11 + 5 = 16

// Lendo propriedades: como são "public", podemos ler aqui fora.
echo "Autor: {$livro1->autor}<br>";
echo "Total de páginas: {$livro1->nrPaginas}<br>";

// Também podemos MUDAR uma propriedade public diretamente:
$livro1->anoPublicacao = 1924;
echo "Ano de publicação: {$livro1->anoPublicacao}<br>";


/* ---------------------------------------------------------------------
 *  EXEMPLO 2 - Vários objetos da MESMA classe
 * ---------------------------------------------------------------------
 *
 *  Com a mesma "forma" (classe) fazemos vários "bolos" (objetos).
 *  Cada um guarda as SUAS informações, sem misturar com os outros.
 */
echo '<h2>Exemplo 2 - Dois livros diferentes</h2>';

$livro2 = new Livro('Quarto de Despejo', 'Carolina Maria de Jesus', 200);
$livro2->abrir();
$livro2->avancar(30);   // livro2 está na página 31...

// ...mas o livro1 continua na página 16! Cada objeto tem a sua página.
echo "{$livro1->titulo} continua na página {$livro1->paginaAtual}.<br>";

/*
 *  ATENÇÃO - ERRO COMUM:
 *  $livro3 = new Livro();   // ERRO! Faltam título, autor e páginas.
 *
 *  O PHP mostraria algo como "Too few arguments" (poucos argumentos),
 *  porque o construtor do Livro exige essas 3 informações.
 *
 *  Próximo passo: 03-Carro.php
 */
