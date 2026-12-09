<?php

/*
 * =====================================================================
 *  AULA 04 - INTERFACE: O CONTRATO "CONTROLE"
 * =====================================================================
 *
 *  Pense num videogame. Existe controle do Xbox, controle do PlayStation,
 *  controle genérico... Cada um é fabricado de um jeito diferente.
 *  Mas o JOGO não quer saber quem fabricou: ele só precisa saber que
 *  TODO controle tem os botões de pular, atacar e vibrar.
 *
 *  A INTERFACE é esse ACORDO, esse CONTRATO:
 *  "Quem quiser ser um Controle TEM QUE ter estes métodos."
 *
 *  Uma interface:
 *  - só tem a LISTA de métodos (o nome, o que recebe e o que devolve);
 *  - NÃO tem o código dos métodos (não tem as chaves { });
 *  - NÃO tem propriedades;
 *  - NÃO pode virar objeto:  new Controle()  dá ERRO.
 *
 *  Quem escreve o código de verdade é a CLASSE que assina o contrato
 *  (veja 02-ControleXbox.php e 03-ControlePS.php).
 */

interface Controle {
    /*
     * Repare: termina com ponto e vírgula, e não tem { }.
     * É só a "promessa": todo controle vai ter um getNome()
     * que devolve um texto (string).
     */
    public function getNome(): string;
    public function pular(): string;
    public function atacar(): string;
    public function vibrar(): string;
}
