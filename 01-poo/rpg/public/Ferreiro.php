<?php

$espada = Ferreiro::forjar("Espada Longa", 25);
$machado = Ferreiro::forjar("Machado dos Anões de Mahakam", 50);
$adaga = Ferreiro::forjar("Adaga Enferrujada", 15);

echo "Armas forjadas até agora: " . Ferreiro::totalForjadas() . "<br>";