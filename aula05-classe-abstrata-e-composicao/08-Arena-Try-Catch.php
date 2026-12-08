<?php

try {
    $fantasma = new Arma("Espada Fantasma", -5);
    echo "{$fantasma->getNome()} forjada! <br>";
} catch(InvalidArgumentException $erro) {
    echo "Não foi possível forjar a arma: " . $erro->getMessage() . "<br>";
}
