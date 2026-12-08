<?php

/*
 * =====================================================================
 *  AULA 02 - PASSO 06: USANDO O USUÁRIO (a senha não tem getter)
 * =====================================================================
 */

require_once '05-Usuario.php';

echo '<meta charset="UTF-8">';
echo '<h2>Usuário</h2>';

$usuario = new Usuario('lia@email.com', 'gato1234');
echo "E-mail (public): {$usuario->email}<br>";

/*
 * Um bool (true/false) não aparece bem no echo, então usamos o "if"
 * para mostrar uma mensagem.
 */
if ($usuario->verificarSenha('cachorro')) {
    echo "Senha 'cachorro' está correta.<br>";
} else {
    echo "Senha 'cachorro' está errada.<br>";
}

$usuario->alterarSenha('senhaErrada', 'picapau1234'); // recusado: senha atual errada
$usuario->alterarSenha('gato1234', 'pica');           // recusado: nova senha muito curta
$usuario->alterarSenha('gato1234', 'picapau1234');    // agora sim!

/*
 *  Próximo passo: 07-Produto.php
 */
