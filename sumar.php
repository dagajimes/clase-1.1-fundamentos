<?php

declare(strict_types = 1);

require_once 'Utilidades/Utilidades.php';

use Utilidades\Utilidades as Util;

function main() : void {
    Util::encabezado('sumar numeros', 36);
    $numero1 = Util::leerNumeroEntero('Ingresa primer numero');
    $numero2 = Util::leerNumeroEntero('Ingresa segundo numero');
    $numero3 = Util::leerNumeroEntero('Ingresa tercer numero');
    $numero4 = Util::leerNumeroEntero('Ingresa cuarto numero');
    $suma = calcularSuma($numero1, $numero2, $numero3, $numero4);
    Util::linea(36);
    echo 'La suma es ' . $suma . PHP_EOL;
    Util::linea(36);
}

function calcularSuma(int ...$numeros) : int {
    return array_sum($numeros);
}

main();