<?php

/*
 * =====================================================================
 *  AULA 05 - A ARENA DO FERREIRO (rode no navegador)
 * =====================================================================
 *
 *  Acesse: http://localhost/pao-dos-pobres/aula05-classe-abstrata-e-composicao/07-Arena-do-Ferreiro.php
 *
 *  O ferreiro forja as armas, o cavaleiro escolhe qual usar.
 */

require_once __DIR__.'/../autoload.php';

echo '<meta charset="UTF-8">';

/*
 * 1º criamos as ARMAS (objetos independentes).
 * Elas existem sozinhas, mesmo sem ninguém segurando.
 */
$espada = new Arma("Espada Longa", 25);
// $machado = new Arma("Machado dos Anões de Makaham", 40);
// $adaga = new Arma("Adaga Enferrujada", 15);

/*
 * 2º criamos o cavaleiro e ENTREGAMOS a espada para ele.
 * Repare: o último dado é a variável $espada (um objeto), não um texto.
 */
$sigfried = new Cavaleiro("Sigfried", 120, "Cavaleiro", "Liderança", "Magia", $espada);

echo $espada->__toString() . "<br>";
echo $sigfried->__toString() . "<br>";

// Vilao: ... energia, armadura (armadura 20: segura 20 de cada golpe)
// $letho = new Vilao("Letho", 150, "Feiticeiro", "Mágia de Todos os Elementos", "Ataque de Curta Distância", 150, 20);

// echo '<h2>Com a Espada</h2>';

// $sigfried->atacar($letho);    // espada: 25 - 20 da armadura = 5

// echo '<h2>Trocando a arma</h2>';

/*
 * COMPOSIÇÃO NA PRÁTICA: trocamos a PEÇA, o cavaleiro continua o mesmo.
 * Com herança isso seria impossível: um objeto não troca de classe pai.
 */
// $sigfried->equipar($machado);
// $sigfried->atacar($letho);    // machado: 40 - 20 = 20

// echo '<h2>Golpe especial</h2>';

// usarEspecial() veio do Heroi (a regra), golpeEspecial() é do Cavaleiro.
// $sigfried->usarEspecial($letho);   // machado x 2 = 80 - 20 = 60
// $sigfried->usarEspecial($letho);   // recusado: só 1 por batalha

// echo '<h2>Arma fraca</h2>';

// $sigfried->equipar($adaga);
// $sigfried->atacar($letho);    // adaga: 15 - 20 = menos que 1, vira 1

/*
 *  PARA PENSAR:
 *  O que acontece se dois cavaleiros receberem a MESMA $espada?
 *  Dica: os dois estariam segurando o MESMO objeto, e não uma cópia.
 *
 *  Fim da aula 05!
 */

