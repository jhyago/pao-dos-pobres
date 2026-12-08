<?php

/*
 * =====================================================================
 *  AULA 02 - POR QUE PRECISAMOS DE CLASSES?
 * =====================================================================
 *
 *  Antes de usar classes, vamos ver um PROBLEMA do jeito "antigo"
 *  (só com variáveis e funções soltas).
 *
 *  Acesse: http://localhost/pao-dos-pobres/aula02-encapsulamento/00-por-que-classes.php
 */

echo '<meta charset="UTF-8">';

// Informações de um produto, em variáveis soltas:
$codigo = 10;
$nomeProduto = 'Toddy';
$quantidade = 40;

/*
 *  TENTATIVA QUE NÃO FUNCIONA (feita em aula):
 *
 *  function adicionaAoEstoque(int $valor) {
 *      $quantidade = $quantidade + $valor;   // ERRO!
 *  }
 *
 *  POR QUE DÁ ERRO?
 *  Uma função é como um QUARTO FECHADO. Ela não enxerga as variáveis
 *  que estão do lado de fora. Lá dentro, $quantidade NÃO EXISTE.
 *  O PHP avisa: "Undefined variable $quantidade" (variável não definida).
 *  Isso se chama ESCOPO: cada variável só existe no lugar onde foi criada.
 */

/*
 *  JEITO QUE FUNCIONA (mas é trabalhoso):
 *  Entregar a quantidade para a função E pegar o resultado de volta.
 */
function adicionaAoEstoque(int $quantidadeAtual, int $valorParaAdicionar): int
{
    // "return" devolve o resultado para quem chamou a função.
    return $quantidadeAtual + $valorParaAdicionar;
}

$quantidade = adicionaAoEstoque($quantidade, 15);
echo "Estoque de {$nomeProduto}: {$quantidade}<br>";   // 40 + 15 = 55

/*
 *  QUAL É O PROBLEMA?
 *  - Se tivermos 100 produtos, teremos 300 variáveis soltas!
 *    ($codigo1, $nome1, $quantidade1, $codigo2, $nome2...)
 *  - Nada impede alguém de fazer:  $quantidade = -999;
 *  - Os dados (variáveis) e as ações (funções) ficam separados.
 *
 *  A SOLUÇÃO: CLASSES!
 *  Uma classe junta, num pacote só:
 *    - os DADOS   (propriedades) -> código, nome, quantidade
 *    - as AÇÕES   (métodos)      -> entrada(), saida()
 *  E os métodos enxergam os dados usando o $this.
 *
 *  E com "private" ainda podemos PROTEGER os dados de mudanças erradas.
 *  Veja como isso fica no arquivo 07-Produto.php!
 *
 *  Próximo passo: 01-ContaBancaria.php
 */

// Bônus: mb_strlen conta quantas letras tem um texto (funciona com acentos).
$tamanhoNome = mb_strlen($nomeProduto);
echo "O nome '{$nomeProduto}' tem {$tamanhoNome} letras.<br>";
