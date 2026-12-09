<?php

/*
 * =====================================================================
 *  AULA 04 - PASSO 04: O JOGO USANDO QUALQUER CONTROLE
 * =====================================================================
 *
 *  Acesse: http://localhost/pao-dos-pobres/aula04-interface/04-usando-os-controles.php
 */

require_once '02-ControleXbox.php';
require_once '03-ControlePS.php';

echo '<meta charset="UTF-8">';

/*
 * O PULO DO GATO:
 * Esta função pede um "Controle", e não um "ControleXbox".
 * Então ela aceita QUALQUER classe que cumpra o contrato Controle.
 *
 * O jogo não sabe (e não precisa saber) qual é a marca do controle.
 * Ele só sabe que, se é um Controle, tem pular(), atacar() e vibrar().
 *
 * Amanhã alguém cria um ControleNintendo implements Controle,
 * e esta função funciona com ele SEM mudar nenhuma linha!
 */
function jogar(Controle $controle): void {
    // Os métodos usam "return" (devolvem o texto), então aqui fazemos o echo.
    echo $controle->getNome();
    echo $controle->pular();
    echo $controle->atacar();
    echo $controle->vibrar();
}

echo '<h2>Jogando com o Xbox</h2>';
jogar(new ControleXbox());

echo '<h2>Jogando com o PlayStation</h2>';
jogar(new ControlePS());

/*
 *  TESTE: tire as // e veja o erro.
 *  // $controle = new Controle();
 *  Interface é só o contrato, não dá para criar um objeto dela.
 *
 *  Próximo passo: 05-PodeCurar.php (agora a interface entra no nosso RPG!)
 */
