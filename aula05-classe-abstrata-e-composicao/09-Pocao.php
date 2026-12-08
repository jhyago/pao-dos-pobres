<?php 


// 1 - Crie a classe Pocao - OK, com private string $nome e private int $cura. - OK
// 2 - O construtor só aceita cura de 1 a 100 - OK. Fora disso, lance uma InvalidArgumentException com a mensagem A cura precisa estar entre 1 e 100. - OK
// 3 - Crie os getters getNome() e getCura(). - OK
// 4 - Na mesma página, dentro de um try, crie uma poção de cura 20 e mostre. Depois, crie uma de cura 500.
// 5 - No catch, mostre Não deu para preparar: e a mensagem do erro.
// 6 - No fim, mostre O laboratório continua aberto! e confira que essa linha aparece.

class Pocao {
    private string $nome;
    private int $cura;

    public function __construct(string $nome, int $cura) {
        if($cura <= 0 || $cura > 100) {
            throw new InvalidArgumentException("A cura precisa estar entre 1 e 100. <br>");
        }

        $this->nome = $nome;
        $this->cura = $cura;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function getCura(): int {
        return $this->cura;
    }
}

echo '<meta charset="UTF8"';

try {
    $pequena = new Pocao("Poção pequena", 20);
    echo "{$pequena->getNome()} pronta: cura {$pequena->getCura()}. <br> ";

    $milagrosa = new Pocao("Poção Milagrosa", 500);
    echo "{$milagrosa->getNome()} pronta. <br>";
} catch(InvalidArgumentException $erroooou) {
    echo "Não deu para preparar: " . $erroooou->getMessage(). "<br>";
}