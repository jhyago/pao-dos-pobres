<?php

/*
 * =====================================================================
 *  AULA 02 - CLASSE CONTA BANCÁRIA  (public x private)
 * =====================================================================
 *
 *  NOVIDADE DESTA AULA: a palavra "private" (privado).
 *
 *  public  -> PORTA ABERTA.  Qualquer código, de qualquer lugar,
 *             pode ler e mudar.
 *  private -> PORTA TRANCADA. Só o código DENTRO desta classe
 *             pode ler e mudar.
 *
 *  POR QUE ISSO IMPORTA?
 *  Imagine se o saldo fosse public. Qualquer um poderia escrever:
 *      $conta->saldo = 1000000;   // ganhou um milhão do nada!
 *
 *  Com "private", o único jeito de mexer no saldo é pelos métodos
 *  depositar() e sacar(), e eles CONFEREM se está tudo certo.
 *  É como no banco de verdade: você não entra no cofre,
 *  você pede para o caixa, e o caixa segue as regras.
 *
 *  Esse "esconder e proteger os dados" tem nome: ENCAPSULAMENTO.
 *
 *  Para ver funcionando: 02-usando-a-ContaBancaria.php
 */

class ContaBancaria
{
    // Ninguém de fora da classe consegue ver ou mudar estas informações.
    private string $titular;
    private float $saldo;   // float = número com vírgula (casas decimais), ex.: 150.75

    /*
     * CONSTRUTOR: roda sozinho no momento do "new".
     * Ex.: $conta = new ContaBancaria('Maurício', 100);
     */
    public function __construct(string $titular, float $saldoInicial)
    {
        // Aqui DENTRO da classe podemos mexer nas propriedades private.
        $this->titular = $titular;
        $this->saldo = $saldoInicial;
    }

    /*
     * Métodos "public" são os BOTÕES que oferecemos para quem está fora.
     * A pessoa não mexe no saldo diretamente: ela aperta o botão "depositar".
     */
    public function depositar(float $valor)
    {
        $this->saldo += $valor;   // saldo = saldo + valor
        echo "Depósito de R$ {$valor} realizado.<br>";
    }

    public function sacar(float $valor)
    {
        // REGRA DE PROTEÇÃO: não deixa sacar mais do que tem.
        if ($valor > $this->saldo) {
            echo "Saldo insuficiente para sacar R$ {$valor}.<br>";
        } else {
            $this->saldo -= $valor;   // saldo = saldo - valor
            echo "Saque de R$ {$valor} realizado.<br>";
        }
    }

    public function exibirSaldo()
    {
        echo "Saldo de {$this->titular}: R$ {$this->saldo}<br>";
    }

    /*
     * ---------------- GETTERS (métodos de BUSCAR) ----------------
     *
     * "get" em inglês = pegar, buscar.
     * O getter é um método que só DEVOLVE (return) o valor guardado.
     * Assim, quem está fora pode LER o saldo, mas NÃO pode MUDAR.
     *
     * O ": float" depois dos parênteses avisa: "este método devolve
     * um número com vírgula".
     *
     * Diferença entre echo e return:
     *   echo   -> MOSTRA na tela.
     *   return -> DEVOLVE o valor para quem chamou, que decide o que fazer
     *             (mostrar, somar, guardar numa variável...).
     */
    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getTitular(): string
    {
        return $this->titular;
    }

    /*
     * Repare: NÃO criamos setSaldo().
     * Se existisse, qualquer um poderia trocar o saldo por qualquer valor,
     * e a proteção do "private" não serviria para nada.
     * O saldo só muda por depositar() e sacar().
     */
}
