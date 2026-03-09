<?php

declare(strict_types = 1);

require_once 'Utilidades/Utilidades.php';

use Utilidades\Utilidades as Util;

function main() : void {
    Util::encabezado('calculadora indice de masa corporar', 50);
    $peso = Util::leerNumeroDecimal('Ingresa tu peso (kg)');
    $altura = Util::leerNumeroDecimal('Ingresa tu altura (mts)');
    $imc = calcularIMC($peso, $altura);
    Util::linea(50);
    $msj = 'El indice de masa corporar es';
    $imc = round($imc, 2);
    $status= strtoupper(statusIMC($imc)) ;
    echo "$msj $imc ($status)\n";
    Util::linea(50);
}

function calcularIMC(float $peso, float $altura) : float {
    return $peso / pow($altura, 2);
}

function statusIMC(float $imc) :string {
    if ($imc <18.5) {
        return 'bajo peso';
    } else if ($imc >= 18.5 && $imc < 24.99){
        return 'peso normal';
    } else if ($imc >= 24.99 && $imc < 29.99){
    return 'sobrepeso';
    } else {
        return 'obesidad';
    }

}

main();