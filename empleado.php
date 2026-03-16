<?php

declare (strict_types=1);

require_once 'Utilidades/Utilidades.php';

use Utilidades\Utilidades as util;

function main(): void{

//Definir un array asociativo
$empleado = [
 'cedula'=> '33.308.377',
 'nombre'=> 'Yonaiker',
 'apellido'=> 'Yuribez',
 'edad'=> 18,
 'sueldo'=> 150 ,

];

Util::encabezado('Nombre completo del empleado',50);
$nombrecompleto = strtoupper($empleado ['nombre'] . ' ' . $empleado['apellido']);
echo "Nombre completo del empleado: $nombrecompleto \n";


Util::encabezado('datos del empleado' , 50);
foreach ($empleado as $key => $value) {
    $key= strtoupper($key);
    echo "$key: $value \n";
}
Util::linea (50);

} 

main();