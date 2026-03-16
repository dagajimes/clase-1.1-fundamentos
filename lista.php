<?php

declare(strict_types=1);

require_once 'Utilidades/Utilidades.php';

use Utilidades\Utilidades as Util;

function main(): void
{

    //Definir un array indexado llamado edades
    $edades = [17, 16, 15, 14, 13, 12,];
    util::linea(50);
    echo 'Cantidad de edades: ' . count($edades) . "\n";
    util::linea(50);
    echo 'La tercera edad es:' . $edades[2] . "\n";
    util::linea(50);
    echo 'La quinta edad es: ' . $edades[4] . "\n";
    util::linea(50);
    $ultimoindice = count($edades) - 1;
    echo 'La ultima edad es: ' . end($edades) . "\n";
    util::linea(50);
    array_push($edades, 11, 10, 9, 8,19,20,21) . "\n";
    print_r($edades);
    $porcionEdades=array_slice($edades, 5, 3);
    print_r($porcionEdades);
    Util::encabezado('ver lista de edades (for i)', 50);
    for ($i = 0; $i < count($edades); $i++) {
        echo "La edad es $edades[$i] años \n";
    }

    Util::encabezado('lista de edades (forEach)', 50);
    foreach ($edades as $edad) {
        echo "La edad es $edad años \n";
    }

    Util::encabezado('edades ordenadas ascendente',50);
    sort($edades);
    foreach ($edades as $edad) {
        echo "la edad es $edad años \n";
    }

    Util:: encabezado('edades ordenadas descendente', 50);
    rsort($edades);
    foreach ($edades as $edad){
        echo "La edad es $edad años \n";
    }

    
    Util::encabezado('mayores de edad',50);
    $mayoresEdad =array_filter($edades, function ($edad) {
    $edad >=18;
    return $edad>=18;
    });

    foreach ($mayoresEdad as $edad) {
        echo "La edad es $edad años \n";
    }


    Util::encabezado('menores de edad',50);
    $menoresEdad =array_filter($edades,fn($edad)=> $edad <18);

    foreach ($menoresEdad as $edad) {
        echo "La edad es $edad años \n";
    }
    Util::encabezado('mostrar edades unicas',50);
    $edadesUnicas = array_unique($edades);
    foreach ($edadesUnicas as $edad){
    echo "La edad es $edad años \n";
    }
}
    

main();
