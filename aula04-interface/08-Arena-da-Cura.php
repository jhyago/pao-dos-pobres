<?php

/*
 * =====================================================================
 *  AULA 04 - A ARENA DA CURA (arquivo para rodar no navegador)
 * =====================================================================
 *
 *  Acesse: http://localhost/pao-dos-pobres/aula04-interface/08-Arena-da-Cura.php
 *
 *  Reaproveitamos os personagens da aula 03 e acrescentamos
 *  quem PODE CURAR.
 */

require_once __DIR__ . '/../aula03-heranca/02-Guerreiro.php';
require_once __DIR__ . '/../aula03-heranca/06-Vilao.php';
require_once __DIR__ . '/06-Curandeiro.php';
require_once __DIR__ . '/07-Paladino.php';

echo '<meta charset="UTF-8">';

// Personagens da aula 03
$thor = new Guerreiro("Thor", 100, "Guerreiro", "Habilidade de Raios", "Ficar sem seu martelo", "Armadura de Odin", "Martelo", "Não tem", 15);
$Vilgefortz = new Vilao("Vilgefortz", 100, "Feiticeiro", "Mágias de Todos os Elementos", "Desconhecidas", 200, 30);

// Os novos, que assinaram o contrato PodeCurar
$irmaClara = new Curandeiro("Irmã Clara", 70, "Curandeira", "Orações", "Combate corpo a corpo");
$arthur = new Paladino("Arthur", 110, "Paladino", "Fé inabalável", "Magia sombria", "Armadura Sagrada", "Excalibur", "Cavalo branco", 12);


echo '<h2>O vilão ataca</h2>';

$Vilgefortz->lancarFeitico($thor);   // Thor: 100 - 25 = 75
$Vilgefortz->lancarFeitico($thor);   // Thor: 75 - 25  = 50


echo '<h2>Quem pode curar, cura!</h2>';

/*
 * Uma lista só com quem assinou o contrato PodeCurar.
 * A Irmã Clara é Personagem, o Arthur é Guerreiro (famílias diferentes),
 * mas os dois têm curar(). O foreach não precisa saber quem é quem.
 */
$quemPodeCurar = [$irmaClara, $arthur];

foreach ($quemPodeCurar as $curador) {
    $curador->curar($thor);
}


echo '<h2>O Paladino continua sendo um Guerreiro</h2>';

// Herdou do Guerreiro: o soco forte e o golpear().
$arthur->atacar($Vilgefortz);
$arthur->golpear($Vilgefortz);


/*
 * Uma função que pede "PodeCurar": aceita QUALQUER um que assinou o contrato,
 * igual à função jogar(Controle $controle) do 04-usando-os-controles.php.
 */
function socorrer(PodeCurar $curador, Personagem $ferido): void {
    echo "Socorro! Alguém precisa de cura!<br>";
    $curador->curar($ferido);
}

echo '<h2>Socorro!</h2>';
socorrer($irmaClara, $arthur);

/*
 *  TESTE: tire as // e veja o erro.
 *  // socorrer($thor, $arthur);
 *  O Thor é um Guerreiro comum, NÃO assinou o contrato PodeCurar.
 *  O PHP avisa: o 1º parâmetro precisa ser do tipo PodeCurar.
 *
 *  Próximo passo: pasta aula05-classe-abstrata-e-composicao
 */
