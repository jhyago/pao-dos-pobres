<?php

/*
 * =====================================================================
 *  AULA 02 - PASSO 02: USANDO A CONTA BANCÁRIA (o saldo é private)
 * =====================================================================
 *
 *  Acesse: http://localhost/pao-dos-pobres/aula02-encapsulamento/
 *  e clique neste arquivo.
 */

require_once '01-ContaBancaria.php';

echo '<meta charset="UTF-8">';
echo '<h2>Conta Bancária</h2>';

$conta = new ContaBancaria('Maurício', 100);
$conta->depositar(100);   // 100 + 100 = 200
$conta->sacar(80);        // 200 - 80  = 120
$conta->sacar(1000);      // recusado: não tem 1000 na conta
$conta->exibirSaldo();

// Usando o GETTER: pegamos o valor e fazemos o que quisermos com ele.
$saldoAtual = $conta->getSaldo();
echo "Saldo de {$conta->getTitular()} guardado numa variável: R$ {$saldoAtual}<br>";

/*
 *  TESTE: tire as duas barras // da linha abaixo e recarregue a página.
 *
 *  // $conta->saldo = 1000000;
 *
 *  Vai aparecer: "Cannot access private property ContaBancaria::$saldo"
 *  Tradução: "Não é possível acessar a propriedade privada saldo".
 *  É o PHP protegendo o saldo! Depois coloque as // de volta.
 *
 *  Próximo passo: 03-Pessoa.php
 */
