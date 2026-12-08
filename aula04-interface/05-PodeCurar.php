<?php

/*
 * =====================================================================
 *  AULA 04 - INTERFACE NO RPG: "PODE CURAR"
 * =====================================================================
 *
 *  Voltando para a nossa arena da aula 03.
 *  Queremos que ALGUNS personagens saibam curar: um Curandeiro,
 *  um Paladino... mas eles são de famílias diferentes!
 *    - O Curandeiro é filho direto do Personagem.
 *    - O Paladino é filho do Guerreiro.
 *
 *  Herança não resolve: não dá para colocar curar() no Personagem,
 *  senão TODO MUNDO cura (até o Vilão!).
 *
 *  A interface resolve: é um contrato que QUALQUER classe pode assinar,
 *  não importa de qual família ela venha.
 *
 *  HERANÇA x INTERFACE:
 *    extends    -> "É UM"       O Paladino É UM Guerreiro.
 *    implements -> "PODE FAZER" O Paladino PODE CURAR.
 *
 *  Por isso o nome começa com "Pode": PodeCurar, PodeVoar, PodeNadar...
 */

/*
 * A interface fala de Personagem, então o PHP precisa conhecer essa classe.
 *
 * __DIR__ quer dizer "a pasta onde ESTE arquivo está".
 * __DIR__ . '/../aula03-heranca/01-Personagem.php' significa:
 *   "saia desta pasta (..), entre na aula03-heranca e pegue o 01-Personagem.php".
 * O ponto (.) junta os dois textos.
 *
 * Por que não só '../aula03-heranca/...'? Porque, sem o __DIR__, o PHP
 * conta o caminho a partir do arquivo que você ABRIU no navegador,
 * e não a partir deste aqui. Com __DIR__ funciona de qualquer lugar.
 */
require_once __DIR__ . '/../aula03-heranca/01-Personagem.php';

interface PodeCurar {
    // Contrato: quem pode curar recebe um Personagem (o aliado) e cura ele.
    public function curar(Personagem $aliado): void;
}
