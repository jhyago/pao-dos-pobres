<?php

class Ferreiro {
    private static int $armasForjadas = 0;

    public static function forjar(string $nome, int $dano): Arma {
        self::$armasForjadas++;
        echo "O ferreiro forjou {$nome}. <br>";
        return new Arma($nome, $dano);
    }

    public static function totalForjadas(): int {
        return self::$armasForjadas;
    }
}