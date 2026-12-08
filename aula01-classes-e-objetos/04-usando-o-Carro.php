<?php

/*
 * =====================================================================
 *  AULA 01 - PASSO 04: USANDO A CLASSE CARRO
 * =====================================================================
 *
 *  O Carro NÃO tem __construct, então criamos com "new Carro()"
 *  (parênteses vazios) e preenchemos as propriedades depois.
 */

require_once '03-Carro.php';

echo '<meta charset="UTF-8">';
echo '<h2>Carro</h2>';

$carro1 = new Carro();
$carro1->modelo = 'Marea Turbo';
$carro1->ano = 2004;

$carro1->acelerar(60);    // 0 + 60   = 60 km/h
$carro1->acelerar(120);   // 60 + 120 = 180 km/h

$carro2 = new Carro();
$carro2->modelo = 'Fusca';
$carro2->ano = 1975;
$carro2->acelerar(40);    // o Fusca começa do zero, não tem nada a ver com o Marea

/*
 *  PERGUNTA PARA PENSAR:
 *  O que aconteceria se alguém escrevesse isto?
 *
 *      $carro1->velocidadeAtual = -500;
 *
 *  O PHP deixaria! Como a propriedade é "public", qualquer um muda
 *  para qualquer valor, até um valor sem sentido.
 *
 *  Na AULA 02 vamos aprender a PROTEGER as informações com "private".
 *  Próximo passo: pasta aula02-encapsulamento, arquivo 00-por-que-classes.php
 */
