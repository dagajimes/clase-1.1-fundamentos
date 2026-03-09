<?php

declare (strict_types = 1);

require_once 'Utilidades/Utilidades.php';
require_once 'Utilidades/alumno.php';

use Utilidades\Utilidades as Util;
use Utilidades\Alumno;

function main() : void {
    Util::encabezado('registro de alumnos', 45);
    $alumno = new Alumno (
        '33.308.377',
        'David',
        'Jaimes',
        16,
        1.62,
        1256.66,
        true,
        1


    );
    echo 'Generando alumno ...' . PHP_EOL;
    verDatosAlumno ($alumno); 
}
function verDatosAlumno(Alumno $alumno) :void {
    Util::encabezado('datos del alumno', 45);
    echo 'Cedula : ' . $alumno->getCedula() . PHP_EOL;
    $nombrecompleto = $alumno->getnombre() . ' '. $alumno->getapellido();
    echo 'Nombre completo : ' . strtoupper($nombrecompleto) . PHP_EOL;
    echo 'Edad : ' . $alumno->getEdad() . ' años'. PHP_EOL;
    echo 'Altura : ' . $alumno->getAltura() . ' metros'. PHP_EOL;
    $matricula = number_format( $alumno->getMatricula(), 2, ',', '.');
    echo "Costo de la matricula es $matricula \n";
    $sexo= obtenersexo($alumno->getSexo());
    echo "Sexo: $sexo \n";
    $turno= obtenerTurno($alumno-> getTurno());
    echo "turno: $turno \n";
    Util :: linea(45);
}
function obtenersexo(bool $sexo): string {

/* if ($sexo) {
return 'Femenino';

} else {
return 'Masculino';

} */

return $sexo ? 'Masculino': 'Masculino';

}

function obtenerturno(int $turno) : string {
    return match ($turno) {
     1 => 'Mañana' ,
     2 =>  'Tarde',
     3 => 'Noche',
     default => 'No tiene turno',
         
    };
}

main();