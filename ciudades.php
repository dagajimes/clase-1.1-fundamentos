<?php
require_once "Utilidades/Utilidades.php";


use Utilidades\Utilidades as Util;

const NRO_CIUDADES = 6;

function main(): void
{
    //Definir un array ciudades
    $ciudades = [];
    $avisos = [
        'primera',
        'segunda',
        'tercera',
        'cuarta',
        'quinta',
        'sexta',
    ];
    $nroCiudades = 6;
    
    Util::encabezado('ingreso de ciudades', 45);
    for ($i=0; $i <NRO_CIUDADES; $i++) {
        
        $ciudad= Util::leerTexto('ingresa ' . $avisos [$i] . ' la ciudad', 'ciudad');
        array_push($ciudades, $ciudad);
    }
Util::encabezado('ver ciudades', 45);
foreach ($ciudades as $ciudad) {
    $ciudad= strtoupper($ciudad);
    echo "La ciudad es $ciudad \n";
}
}

//Cuidado con el main

main();
