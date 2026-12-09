<?php

/*
 * =====================================================================
 *  AULA 02 - PASSO 08: USANDO O PRODUTO (método private na validação)
 * =====================================================================
 */

require_once '07-Produto.php';

echo '<meta charset="UTF-8">';
echo '<h2>Produto (estoque)</h2>';

$trakinas = new Produto();
$trakinas->codigo = '10';
$trakinas->nome = 'Trakinas';

$trakinas->entrada(20);   // estoque: 20
$trakinas->entrada(-2);   // recusado: quantidade inválida
$trakinas->saida(5);      // estoque: 15
$trakinas->saida(100);    // recusado: não tem 100 no estoque
echo "Estoque final de {$trakinas->nome}: {$trakinas->getQuantidade()}<br>";

/*
 *  TESTE: tire as // e veja o erro. O método é private!
 *  // $trakinas->quantidadeValida(5);
 *
 *  Fim da aula 02! Revise tudo no diagrama-aulas-01-e-02.excalidraw.
 */
