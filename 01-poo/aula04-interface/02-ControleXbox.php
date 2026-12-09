<?php

/*
 * =====================================================================
 *  AULA 04 - CLASSE QUE CUMPRE O CONTRATO: CONTROLE DO XBOX
 * =====================================================================
 */

require_once '01-Controle.php';

/*
 * "implements" = "implementa", "cumpre".
 * Lemos: "a classe ControleXbox CUMPRE o contrato Controle".
 *
 * Com isso, a classe é OBRIGADA a escrever TODOS os métodos da interface.
 * Se esquecer um só (apague o vibrar() para testar), o PHP dá erro:
 *   "Class ControleXbox contains 1 abstract method..."
 *   (a classe tem 1 método que não foi escrito)
 */
class ControleXbox implements Controle {

    // Cada método agora TEM código: é o jeito do Xbox de fazer.
    public function getNome(): string {
        return 'Controle do Xbox. <br>';
    }

    public function pular(): string {
        return 'Apertou o botão A. <br>';
    }

    public function atacar(): string {
        return 'Apertou o botão X. <br>';
    }

    public function vibrar(): string {
        return 'Os motores de vibração tremem.<br>';
    }
}
