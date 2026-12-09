<?php

/*
 * =====================================================================
 *  AULA 02 - CLASSE PESSOA  (getter e setter)
 * =====================================================================
 *
 *  Enunciado do exercício:
 *  - Criem a classe Pessoa com a propriedade private string $nome.
 *  - Criem um construtor que recebe o nome.
 *  - Criem o método getNome(), que devolve esse nome.
 *  - No arquivo de teste: echo $pessoa->getNome();  (veja 04-usando-a-Pessoa.php)
 *
 *  Também acrescentamos um setNome(), para ver o SETTER funcionando.
 *
 *  RESUMO DOS MÉTODOS ACESSORES E MODIFICADORES:
 *    GET (acessor)    -> BUSCA uma informação.    "Me diga o seu nome."
 *    SET (modificador)-> ATUALIZA uma informação. "Troque o seu nome."
 *
 *  Padrão de nomes: get + NomeDaPropriedade  -> getNome()
 *                   set + NomeDaPropriedade  -> setNome()
 *
 *  Para ver funcionando: 04-usando-a-Pessoa.php
 */

class Pessoa
{
    private string $nome;

    public function __construct(string $nome)
    {
        // Aproveitamos o próprio setter, assim a regra de validação
        // vale também na hora de criar a pessoa.
        $this->setNome($nome);
    }

    // GETTER: só devolve o valor. Não muda nada.
    public function getNome(): string
    {
        return $this->nome;
    }

    /*
     * SETTER: recebe um valor novo e guarda.
     * A grande vantagem: podemos CONFERIR o valor antes de guardar!
     * Se o nome fosse public, ninguém conferiria nada.
     *
     * ": void" quer dizer "este método não devolve nada" (vazio).
     */
    public function setNome(string $nome): void
    {
        // trim() tira os espaços do começo e do fim: "  Ana  " vira "Ana".
        $nome = trim($nome);

        if ($nome === '') {
            echo "O nome não pode ficar vazio.<br>";
            return;   // "return" aqui faz o método PARAR e não guardar nada.
        }

        $this->nome = $nome;
    }
}
