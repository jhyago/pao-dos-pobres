<?php

/*
 * =====================================================================
 *  AULA 02 - PASSO 04: USANDO A PESSOA (getter e setter)
 * =====================================================================
 */

require_once '03-Pessoa.php';

echo '<meta charset="UTF-8">';
echo '<h2>Pessoa (get e set)</h2>';

$pessoa = new Pessoa('Carolina');
echo "Nome: {$pessoa->getNome()}<br>";       // GET: busca a informação

$pessoa->setNome('Carolina Maria de Jesus'); // SET: atualiza a informação
echo "Nome atualizado: {$pessoa->getNome()}<br>";

$pessoa->setNome('   ');                     // recusado pelo setter: nome vazio
echo "Nome continua: {$pessoa->getNome()}<br>";

/*
 *  TESTE: tire as // e veja o erro. O nome é private!
 *  // echo $pessoa->nome;
 *
 *  Próximo passo: 05-Usuario.php
 */
