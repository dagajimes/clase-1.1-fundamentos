<?php

namespace Utilidades;

class Utilidades
{
    public static function linea(int $largo): void
    {
        echo str_repeat('═', $largo) . PHP_EOL;
    }

    private static function centrar(string $texto, int $largo): string
    {
        $relleno = intval(($largo - strlen($texto)) / 2);
        $textoCentrado = str_repeat(' ', $relleno) . $texto;
        return $textoCentrado;
    }

    public static function encabezado(string $titulo, int $largo): void
    {
        self::linea($largo);
        echo self::centrar(strtoupper($titulo), $largo) . PHP_EOL;
        self::linea($largo);
    }

    public static function leerNumeroEntero(string $msj) : int {
        while (true) {
            $numero = intval(readline($msj . ': '));
            if (filter_var($numero, FILTER_VALIDATE_INT) == true) {
                return $numero;
            } else {
                echo 'Debe escribir un numero entero...' . PHP_EOL;
            }  
        }
    }

    public static function leerNumeroDecimal(string $msj) : float {
        while (true) {
            $numero = floatval(readline($msj . ': '));
            if (filter_var($numero, FILTER_VALIDATE_FLOAT) == true) {
                return $numero;
            } else {
                echo 'Debe escribir un numero...' . PHP_EOL;
            }
        }
    }
    public static function leerTexto(string $msj, string $aviso) : string{
    while (true) {
        $texto = trim (readline($msj . ': '));
        if ($texto!== '') {
         return $texto;  
        } else {
         echo "Debe escribir $aviso \n";   
        }
        
        
    }
    
}
}

