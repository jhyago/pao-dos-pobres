<?php

/*
 * =====================================================================
 *  AULA 04 - OUTRA CLASSE, O MESMO CONTRATO: CONTROLE DO PLAYSTATION
 * =====================================================================
 *
 *  Mesmos métodos do Xbox (o contrato manda), mas cada um
 *  feito do JEITO do PlayStation: outros botões, outra vibração.
 *
 *  Compare lado a lado com o 02-ControleXbox.php.
 */

require_once '01-Controle.php';

class ControlePS implements Controle {

    public function getNome(): string {
        return 'Controle da Playstation. <br>';
    }

    public function pular(): string {
        return 'Apertou o botão X. <br>';
    }

    public function atacar(): string {
        return 'Apertou o botão Quadrado. <br>';
    }

    public function vibrar(): string {
        return 'O controle vibra e o alto-falante faz barulho.<br>';
    }
}
