<?php

/*
 * =====================================================================
 *  AULA 02 - CLASSE USUÁRIO  (quando NÃO criar getter)
 * =====================================================================
 *
 *  Enunciado do exercício:
 *  01. Crie a classe Usuario com public string $email e private string $senha,
 *      e um construtor que recebe os dois.
 *  02. Crie o verificarSenha(string $tentativa): bool, que compara a
 *      tentativa com a senha guardada.
 *  03. Crie o alterarSenha(string $atual, string $nova): void.
 *      Ele recusa quando a senha atual está errada ou quando a nova tem
 *      menos de 8 caracteres. NÃO crie getSenha().
 *
 *  LIÇÃO IMPORTANTE:
 *  Nem toda propriedade private precisa de getter e setter!
 *  A senha é segredo: ninguém de fora deve conseguir LER a senha.
 *  No lugar de getSenha(), oferecemos verificarSenha(), que só responde
 *  "sim, está certa" ou "não, está errada".
 *
 *  Para ver funcionando: 06-usando-o-Usuario.php
 */

class Usuario
{
    public string $email;    // o e-mail pode ser visto por todos
    private string $senha;   // a senha fica trancada dentro do objeto

    public function __construct(string $email, string $senha)
    {
        $this->email = $email;
        $this->senha = $senha;
    }

    /*
     * Compara a tentativa com a senha guardada.
     * ": bool" = devolve true (verdadeiro) ou false (falso).
     *
     * O === compara se os dois são EXATAMENTE iguais
     * (mesmo valor e mesmo tipo). "gato1234" === "gato1234" -> true
     */
    public function verificarSenha(string $tentativa): bool
    {
        return $tentativa === $this->senha;
    }

    public function alterarSenha(string $atual, string $nova): void
    {
        // O ! quer dizer "NÃO". Lemos: "se NÃO verificar a senha atual..."
        // Repare: um método da classe pode chamar OUTRO método com $this.
        if (!$this->verificarSenha($atual)) {
            echo "Senha atual incorreta.<br>";
            return;   // para o método aqui, a senha NÃO é trocada
        }

        // mb_strlen conta quantos caracteres tem o texto.
        if (mb_strlen($nova) < 8) {
            echo "A nova senha precisa de pelo menos 8 caracteres.<br>";
            return;
        }

        // Se passou pelas duas conferências, aí sim troca a senha.
        $this->senha = $nova;
        echo "Senha alterada com sucesso.<br>";
    }
}
