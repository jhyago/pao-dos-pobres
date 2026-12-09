<?php

/*
 * =====================================================================
 *  AULA 03 - A ARENA (arquivo para rodar no navegador)
 * =====================================================================
 *
 *  Acesse: http://localhost/pao-dos-pobres/aula03-heranca/07-Arena.php
 *
 *  Aqui criamos os personagens e colocamos todos para lutar.
 *  Os arquivos 01 a 06 só DESCREVEM as classes.
 */

/*
 * Não precisamos trazer o 01-Personagem.php: cada filho já traz o pai.
 * E o require_ONCE garante que o Personagem seja carregado UMA vez só,
 * mesmo que 4 arquivos peçam por ele.
 */
require_once '02-Guerreiro.php';
require_once '03-Mago.php';
require_once '04-Arqueiro.php';
require_once '05-MagoTrovao.php';
require_once '06-Vilao.php';

echo '<meta charset="UTF-8">';

/* ---------------------------------------------------------------------
 *  CRIANDO OS PERSONAGENS
 * ---------------------------------------------------------------------
 *  Os 5 primeiros dados vão para o PAI (Personagem):
 *      nome, vida, classe, habilidades, fraquezas
 *  Os últimos são de cada FILHO (força, energia, flechas...).
 */

// Guerreiro: ... armadura, arma, montaria, força
$thor = new Guerreiro("Thor", 100, "Guerreiro", "Habilidade de Raios", "Ficar sem seu martelo", "Armadura de Odin", "Martelo", "Não tem", 15);

// Mago: ... energia
$gandalf = new Mago("Gandalf", 100, "Mago Branco", "Convocar Águias", "Pontualidade", 100);

// Arqueiro: ... flechas
$legolas = new Arqueiro("Legolas", 100, "Elfo", "Olhos de Falcão", "Golpes Físicos", 20);

// MagoTrovao: ... energia (o mesmo que o Mago, porque herda dele)
$DrEstranho = new MagoTrovao("Strange", 100, "Mago do Trovão", "Manipula Raios", "Frágil a ataques físicos", 100);

// Vilao: ... energia, armadura
$Vilgefortz = new Vilao("Vilgefortz", 100, "Feiticeiro", "Mágias de Todos os Elementos", "Desconhecidas", 200, 30);


/* ---------------------------------------------------------------------
 *  A EQUIPE: um ARRAY de objetos
 * ---------------------------------------------------------------------
 *  Array é uma LISTA. Os [ ] guardam vários valores numa variável só.
 *  Aqui guardamos personagens de classes DIFERENTES na mesma lista,
 *  e tudo bem: todos SÃO Personagem.
 */
$equipe = [
    $thor,
    $gandalf,
    $legolas,
    $DrEstranho
];

echo '<h2>Apresentação</h2>';

/*
 * foreach = "para cada".
 * Lemos: "PARA CADA item da $equipe, chame o item de $heroi e faça...".
 * Na 1ª volta $heroi é o Thor, na 2ª é o Gandalf, e assim por diante.
 *
 * Todos sabem apresentar(), porque herdaram do Personagem.
 *
 * Atenção: apresentar() já faz o echo sozinho e não devolve nada (void).
 * Por isso chamamos direto, sem colocar "echo" na frente.
 */
foreach ($equipe as $heroi) {
    $heroi->apresentar();
}
$Vilgefortz->apresentar();


/* ---------------------------------------------------------------------
 *  A BATALHA: vendo a herança e a sobrescrita funcionando
 * --------------------------------------------------------------------- */
echo '<h2>Batalha</h2>';

// SOBRESCRITA: o mesmo método atacar(), resultados diferentes.
$gandalf->atacar($thor);   // Mago não reescreveu: usa a versão do PAI (5 de dano)
$thor->atacar($gandalf);   // Guerreiro reescreveu: usa a versão DELE (10 de dano)

// Métodos que só existem na classe filha:
$thor->golpear($Vilgefortz);        // só o Guerreiro tem golpear()
$legolas->atirar($Vilgefortz);      // só o Arqueiro tem atirar()

// HERANÇA EM VÁRIOS NÍVEIS: o MagoTrovao usa métodos do Mago (o pai dele).
$DrEstranho->lancaRaio($Vilgefortz);    // método do próprio MagoTrovao
$DrEstranho->lancarFeitico($Vilgefortz); // herdado do Mago
$DrEstranho->beberPocao();               // a versão do Mago: cura 20 E recupera energia

// Thor não é mago: usa a poção do Personagem (só cura a vida).
$thor->beberPocao(10);

// O Vilão também é um Mago, então sabe lançar feitiço!
$Vilgefortz->lancarFeitico($legolas);

/*
 * A EQUIPE ATACA JUNTA.
 * O foreach chama atacar() em cada herói, e CADA UM ataca do SEU jeito:
 * o Thor com o soco forte (versão do Guerreiro), os outros com o soco
 * normal (versão do Personagem). E o Vilão defende com a armadura dele.
 * O código do foreach não precisa saber quem é quem!
 */
echo '<h2>A equipe ataca o vilão</h2>';

foreach ($equipe as $heroi) {
    $heroi->atacar($Vilgefortz);
}

/*
 *  TESTES (tire as // e veja o erro, depois coloque de volta):
 *
 *  // echo $thor->nome;
 *     ERRO: "nome" é protected. Só a família Personagem acessa.
 *
 *  // $gandalf->golpear($thor);
 *     ERRO: golpear() é do Guerreiro. O Mago NÃO herda do Guerreiro,
 *     são "irmãos", filhos do mesmo pai. Irmão não herda de irmão!
 *
 *  Próximo passo: pasta aula04-interface
 */
