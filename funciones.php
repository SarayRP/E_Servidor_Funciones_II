<?php
declare(strict_types=1);

/* f1_divisibilidad */


function esDivisible(string $numero, int $divisor): bool { /*con bool la funcion devolvera true o false */
    switch ($divisor) { /*utilizamos switch para aplicar criterios diferentes dependiendo del divisor */
        
        case 2: /* sera divisible entre 2 si su ultima cifra es parr */
            $ultima = (int)$numero[strlen($numero)-1];
            return $ultima == 0 || $ultima == 2 || $ultima == 4 || $ultima == 6 || $ultima == 8;

        case 3: /*sera divisible entre 3 si la suma de sus cifras es divisible entre 3 */
        
            return sumaDigitos($numero) % 3 == 0;
        
        case 4: /* divisible entre 4 si las dos ultimas cifras forman numero divisible entre 4 */
            $ultimos = substr($numero, -2);
            $valor = (int)$ultimos;
            return $valor == 0 || $valor == 4 || $valor == 8 || $valor == 12 || $valor == 16 ||
                   $valor == 20 || $valor == 24 || $valor == 28 || $valor == 32 || $valor == 36 ||
                   $valor == 40 || $valor == 44 || $valor == 48 || $valor == 52 || $valor == 56 ||
                   $valor == 60 || $valor == 64 || $valor == 68 || $valor == 72 || $valor == 76 ||
                   $valor == 80 || $valor == 84 || $valor == 88 || $valor == 92 || $valor == 96;

        case 5: /*divisible entre 5 si termina en 0 o 5 */
            $ultima = $numero[strlen($numero)-1];
            return $ultima == '0' || $ultima == '5';

        case 6: /* es divisible entre 6 si es divisible entre 2 y entre 3 */
            return esDivisible($numero,2) && esDivisible($numero,3); /* si divisible entre 2 y 3 = divisible entre 6 */

        case 9: /* divisible entre 9 si la suma de sus cifras es multiplo de 9 */

            return sumaDigitos($numero) % 9 == 0;

        case 10: /*divisible entre 10 si la cifra termina en 0 */
            $ultima = $numero[strlen($numero)-1];
            return $ultima == '0';

        case 11: /* si es multiplo de 11, el numero sera divisible  */
            $par = 0;
            $impar = 0;

            for ($i = 0; $i < strlen($numero); $i++) {
                if ($i % 2 == 0) {
                    $impar += (int)$numero[$i];
                } else {
                    $par += (int)$numero[$i];
                }
            }

            $diferencia = abs($impar - $par);

            if ($diferencia == 0 || $diferencia == 11) {
                return true;
            }

            if ($diferencia > 11) {
                while ($diferencia > 11) {
                    $diferencia -= 11;
                }
                return $diferencia == 0;
            }

            return false;

        default:
            return false;

    }
}

/* f2_suma_digitos */

function sumaDigitos(string $numero): int {
    $suma = 0;
    for ($i = 0; $i < strlen($numero); $i++) { /*recorre cada caracter del numero y lo suma */
        $suma += (int)$numero[$i];
    }

    return $suma;
}

/* f3_contar_digitos */

function contarDigitos(string $numero): int { /*cadena de texto que devuelve un numero entero */
    return strlen($numero); /* cuenta cuantos caracteres tiene el texto */
}

/* f4_invertir_numero */

function invertirNumero(string $numero): string { /*recibe string devuelve string */

    $invertido = "";
    $long = strlen($numero);
    for ($i = $long - 1; $i >= 0; $i--) { /*bucle que recorre el numero al reves */
            $invertido .= $numero[$i]; /*añade cada digito al numero nuevo */
        }
        return $invertido;
}