<?php

// ============================================
// VARIABLES EN PHP
// ============================================

// Las variables en PHP son contenedores que almacenan información
// que puede ser modificada durante la ejecución del programa

// DECLARACIÓN DE VARIABLES
// En PHP, las variables siempre comienzan con el símbolo $
// seguido del nombre de la variable

$nombre = "Juan";  // Variable de tipo string (cadena de texto)
$edad = 25;        // Variable de tipo integer (número entero)

// REGLAS PARA NOMBRAR VARIABLES:
// 1. Deben comenzar con $ seguido de una letra o guion bajo (_)
// 2. No pueden comenzar con un número
// 3. Solo pueden contener caracteres alfanuméricos y guiones bajos (A-z, 0-9, _)
// 4. Son sensibles a mayúsculas y minúsculas ($nombre y $Nombre son diferentes)

$_nombre = "María";      // Válido: comienza con guion bajo
$nombre2 = "Pedro";      // Válido: contiene número (pero no al inicio)
$nombreCompleto = "Ana"; // Válido: camelCase
$nombre_completo = "Luis"; // Válido: snake_case

// $2nombre = "Error";   // Inválido: comienza con número
// $nombre-completo = "Error"; // Inválido: contiene guion

// VARIABLES DINÁMICAS (TIPADO DINÁMICO)
// PHP es un lenguaje de tipado dinámico, lo que significa que no es necesario
// declarar el tipo de dato de una variable antes de usarla

$variable = "Texto";    // Ahora es string
$variable = 100;        // Ahora es integer
$variable = 3.14;       // Ahora es float
$variable = true;       // Ahora es boolean

// ASIGNACIÓN DE VALORES
$a = 10;
$b = $a;    // $b obtiene el valor de $a (10)
$c = &$a;   // $c es una referencia a $a (si $a cambia, $c también)

echo "a: $a, b: $b, c: $c\n"; // a: 10, b: 10, c: 10

$a = 20;
echo "a: $a, b: $b, c: $c\n"; // a: 20, b: 10, c: 20 ($c cambió porque es una referencia)

// ÁMBITO DE LAS VARIABLES (SCOPE)

// 1. VARIABLES LOCALES
// Variables declaradas dentro de una función, solo existen dentro de ella
function funcionEjemplo()
{
  $variableLocal = "Solo existe aquí";
  echo $variableLocal . "\n";
}

// 2. VARIABLES GLOBALES
// Variables declaradas fuera de funciones, existen en todo el script
$variableGlobal = "Soy global";

function usarGlobal()
{
  // Para usar una variable global dentro de una función, se usa la palabra 'global'
  global $variableGlobal;
  echo $variableGlobal . "\n";

  // También se puede acceder usando el array $GLOBALS
  echo $GLOBALS['variableGlobal'] . "\n";
}

// 3. VARIABLES ESTÁTICAS
// Variables que mantienen su valor entre llamadas a la función
function contador()
{
  static $cuenta = 0;  // Se inicializa solo la primera vez
  $cuenta++;
  echo "Cuenta: $cuenta\n";
}

contador(); // Cuenta: 1
contador(); // Cuenta: 2
contador(); // Cuenta: 3

// VARIABLES PREDEFINIDAS (SUPERGLOBALES)
// Son arrays que están siempre disponibles en todos los ámbitos

// $_GET       - Variables enviadas por URL (método GET)
// $_POST      - Variables enviadas por formulario (método POST)
// $_REQUEST   - Combinación de GET, POST y COOKIE
// $_SERVER    - Información del servidor y entorno
// $_SESSION   - Variables de sesión
// $_COOKIE    - Cookies del navegador
// $_FILES     - Archivos subidos por HTTP
// $_ENV       - Variables de entorno
// $GLOBALS    - Referencia a todas las variables globales

echo "\nInformación del servidor:\n";
echo "Archivo actual: " . $_SERVER['PHP_SELF'] . "\n";
echo "Método de solicitud: " . ($_SERVER['REQUEST_METHOD'] ?? 'CLI') . "\n";

// CONSTANTES DE VARIABLES
// Para verificar si una variable está definida, vacía, o es null

$valor = "algo";
$vacio = "";
$nulo = null;

// isset() - Verifica si una variable está definida y no es null
var_dump(isset($valor));     // true
var_dump(isset($noExiste));  // false
var_dump(isset($nulo));      // false

// empty() - Verifica si una variable está vacía
var_dump(empty($valor));     // false
var_dump(empty($vacio));     // true
var_dump(empty($nulo));      // true

// is_null() - Verifica si una variable es null
var_dump(is_null($nulo));    // true
var_dump(is_null($valor));   // false

// DESTRUIR VARIABLES
// unset() elimina una variable y libera memoria
$temporal = "dato temporal";
unset($temporal);
// echo $temporal; // Error: variable no definida

// INTERPOLACIÓN DE VARIABLES EN STRINGS
$nombre = "Carlos";
$edad = 30;

// Con comillas dobles, las variables se interpolan
echo "Hola, soy $nombre y tengo $edad años\n";

// Con comillas simples, las variables NO se interpolan
echo 'Hola, soy $nombre y tengo $edad años\n'; // Imprime literalmente $nombre

// Para expresiones complejas, usar llaves
$persona = ["nombre" => "Ana"];
echo "El nombre es {$persona['nombre']}\n";

// CONCATENACIÓN
// El operador . une strings
echo "Hola " . $nombre . ", tienes " . $edad . " años\n";

// VARIABLES VARIABLES
// Una variable cuyo nombre es el valor de otra variable
$nombreVar = "saludo";
$$nombreVar = "Hola mundo"; // Crea $saludo = "Hola mundo"
echo $saludo . "\n";         // Imprime: Hola mundo

// BUENAS PRÁCTICAS
// 1. Usar nombres descriptivos: $nombreUsuario en lugar de $nu
// 2. Seguir una convención: camelCase o snake_case
// 3. Evitar variables de una sola letra excepto en bucles ($i, $j, $k)
// 4. Inicializar variables antes de usarlas
// 5. Usar isset() o empty() antes de acceder a variables que pueden no existir
