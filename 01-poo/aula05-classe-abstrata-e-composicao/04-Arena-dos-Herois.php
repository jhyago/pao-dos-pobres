<?php

/*
 * =====================================================================
 *  AULA 05 - PASSO 04: A ARENA DOS HERÓIS (rode no navegador)
 * =====================================================================
 *
 *  Acesse: http://localhost/pao-dos-pobres/aula05-classe-abstrata-e-composicao/04-Arena-dos-Herois.php
 */

require_once __DIR__ . '/02-Ladino.php';
require_once __DIR__ . '/03-Bardo.php';
require_once __DIR__ . '/../aula03-heranca/06-Vilao.php';

echo '<meta charset="UTF-8">';

/*
 * O Ladino e o Bardo não têm __construct: usam o do Personagem,
 * com os 5 dados (nome, vida, classe, habilidades, fraquezas).
 */
$garret = new Ladino("Garret", 90, "Ladino", "Furtividade", "Armaduras Pesadas");
$jaskier = new Bardo("Jaskier", 80, "Bardo", "Musicais", "Covardia");

$Vilgefortz = new Vilao("Vilgefortz", 100, "Feiticeiro", "Mágias de Todos os Elementos", "Desconhecidas", 200, 30);

$herois = [$garret, $jaskier];

echo '<h2>Apresentação</h2>';

// apresentar() veio lá do Personagem: Personagem -> Heroi -> Ladino/Bardo.
foreach ($herois as $heroi) {
    $heroi->apresentar();
}

echo '<h2>Golpes especiais</h2>';

/*
 * O MESMO comando para os dois: usarEspecial().
 * A REGRA vem do Heroi, o GOLPE vem de cada filho.
 */
foreach ($herois as $heroi) {
    $heroi->usarEspecial($Vilgefortz);
}

echo '<h2>Tentando de novo...</h2>';

// A regra do Heroi não deixa: o especial é só 1 por batalha.
foreach ($herois as $heroi) {
    $heroi->usarEspecial($Vilgefortz);
}

/*
 *  TESTES (tire as // e veja o erro, depois coloque de volta):
 *
 *  // $heroi = new Heroi("Zé", 100, "Herói", "Nenhuma", "Nenhuma");
 *     ERRO: "Cannot instantiate abstract class Heroi".
 *     Heroi é abstrata: é só a ideia, não dá para criar um objeto dela.
 *
 *  // $garret->golpeEspecial($Vilgefortz);
 *     ERRO: golpeEspecial() é protected. Lá fora, só pelo usarEspecial(),
 *     que confere a regra antes.
 *
 *  Próximo passo: 05-Arma.php
 */
