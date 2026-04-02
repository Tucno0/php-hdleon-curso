<?php

// ============================================
// TIPOS DE DATOS EN PHP
// ============================================

// PHP soporta 10 tipos de datos primitivos divididos en tres categorías:
// - Tipos escalares (4)
// - Tipos compuestos (2)
// - Tipos especiales (2)
// - Tipos avanzados (2)

// ============================================
// 1. TIPOS ESCALARES
// ============================================

// 1.1 BOOLEAN (Booleano)
// Representa verdadero (true) o falso (false)
// Es el tipo más simple

$verdadero = true;
$falso = false;

echo "Boolean: ";
var_dump($verdadero); // bool(true)

// Valores que se consideran FALSE:
// - El booleano FALSE
// - El entero 0
// - El float 0.0
// - String vacío "" y "0"
// - Array vacío []
// - NULL
// - Objeto SimpleXML creado de tags vacíos

$valorCero = 0;
if (!$valorCero) {
  echo "0 se evalúa como false\n";
}

// 1.2 INTEGER (Entero)
// Números enteros sin decimales (positivos o negativos)

$enteroPositivo = 42;
$enteroNegativo = -10;
$enteroOctal = 0755;           // Octal (base 8) - comienza con 0
$enteroHexadecimal = 0xFF;     // Hexadecimal (base 16) - comienza con 0x
$enteroBinario = 0b1111;       // Binario (base 2) - comienza con 0b

echo "\nInteger:\n";
var_dump($enteroPositivo);      // int(42)
var_dump($enteroOctal);         // int(493)
var_dump($enteroHexadecimal);   // int(255)
var_dump($enteroBinario);       // int(15)

// PHP_INT_MAX y PHP_INT_MIN contienen los valores máximos y mínimos
echo "Valor máximo de integer: " . PHP_INT_MAX . "\n";
echo "Tamaño de integer: " . PHP_INT_SIZE . " bytes\n";

// 1.3 FLOAT (Punto flotante)
// También llamados DOUBLE o REAL
// Números con decimales

$float1 = 1.234;
$float2 = -3.14;
$float3 = 3.7e4;    // Notación científica: 3.7 * 10^4 = 37000
$float4 = 2.5E-3;   // 2.5 * 10^-3 = 0.0025

echo "\nFloat:\n";
var_dump($float1);  // float(1.234)
var_dump($float3);  // float(37000)

// PRECAUCIÓN: Los floats no son exactos
$a = 0.1 + 0.2;
echo "0.1 + 0.2 = $a\n";  // 0.3 (pero internamente puede ser 0.30000000000000004)
// Nunca comparar floats con == directamente

// 1.4 STRING (Cadena de texto)
// Secuencia de caracteres

// Comillas simples: interpretación literal
$stringSimple = 'Hola mundo';
$stringConVariable = 'Mi nombre es $nombre'; // No interpola variables

// Comillas dobles: interpola variables y secuencias de escape
$nombre = "Juan";
$stringDoble = "Mi nombre es $nombre";  // Interpola la variable

// Secuencias de escape comunes
$saltoLinea = "Línea 1\nLínea 2";       // \n = salto de línea
$tabulador = "Columna1\tColumna2";      // \t = tabulador
$barraInvertida = "C:\\ruta\\archivo";  // \\ = barra invertida
$comillas = "Él dijo \"Hola\"";         // \" = comillas dobles

echo "\nString:\n";
var_dump($stringSimple);

// Heredoc: para strings multilínea (interpola variables)
$textoLargo = <<<EOT
Este es un texto
que ocupa varias líneas
y puede contener variables: $nombre
EOT;

// Nowdoc: como heredoc pero sin interpolación (como comillas simples)
$textoSinInterpolacion = <<<'EOT'
Este texto no interpola
variables como $nombre
EOT;

// Acceso a caracteres individuales
$texto = "Hola";
echo "\nPrimer carácter: " . $texto[0] . "\n";  // H
echo "Último carácter: " . $texto[-1] . "\n";    // a

// ============================================
// 2. TIPOS COMPUESTOS
// ============================================

// 2.1 ARRAY (Arreglo)
// Colección ordenada de valores con índices

// Array indexado (índices numéricos)
$frutas = ["manzana", "naranja", "plátano"];
$numeros = array(1, 2, 3, 4, 5);  // Sintaxis alternativa

echo "\nArray indexado:\n";
var_dump($frutas);
echo "Primera fruta: " . $frutas[0] . "\n";

// Array asociativo (índices de texto/string - clave => valor)
$persona = [
  "nombre" => "Ana",
  "edad" => 28,
  "ciudad" => "Madrid"
];

echo "\nArray asociativo:\n";
var_dump($persona);
echo "Nombre: " . $persona["nombre"] . "\n";

// Array multidimensional (arrays dentro de arrays)
$matriz = [
  [1, 2, 3],
  [4, 5, 6],
  [7, 8, 9]
];

echo "\nArray multidimensional:\n";
echo "Elemento [1][2]: " . $matriz[1][2] . "\n";  // 6

// Operaciones con arrays
$colores = ["rojo", "verde"];
$colores[] = "azul";           // Agregar al final
array_push($colores, "amarillo"); // Agregar al final (alternativa)
echo "Cantidad de elementos: " . count($colores) . "\n";

// 2.2 OBJECT (Objeto)
// Instancia de una clase

class Persona
{
  // Propiedades
  public $nombre;
  public $edad;

  // Constructor
  public function __construct($nombre, $edad)
  {
    $this->nombre = $nombre;
    $this->edad = $edad;
  }

  // Método
  public function saludar()
  {
    return "Hola, soy {$this->nombre} y tengo {$this->edad} años";
  }
}

$persona1 = new Persona("Carlos", 30);
echo "\nObject:\n";
var_dump($persona1);
echo $persona1->saludar() . "\n";

// ============================================
// 3. TIPOS ESPECIALES
// ============================================

// 3.1 NULL
// Representa una variable sin valor
// Una variable es NULL si:
// - Se le asigna NULL explícitamente
// - No se le ha asignado ningún valor
// - Se usó unset() sobre ella

$variableNula = null;
$variableNoDefinida;  // También es NULL

echo "\nNULL:\n";
var_dump($variableNula);  // NULL

// Verificar NULL
if (is_null($variableNula)) {
  echo "La variable es NULL\n";
}

// 3.2 RESOURCE (Recurso)
// Variable especial que contiene una referencia a un recurso externo
// Ejemplos: conexión de base de datos, archivo abierto, imagen

$archivo = fopen(__FILE__, 'r');  // Abrir archivo para lectura
echo "\nResource:\n";
var_dump($archivo);  // resource
fclose($archivo);    // Cerrar recurso

// ============================================
// 4. TIPOS AVANZADOS (PHP 7.4+)
// ============================================

// 4.1 CALLABLE
// Función o método que puede ser llamado

function miFuncion()
{
  return "Función llamada";
}

$callable1 = 'miFuncion';  // Nombre de función como string
$callable2 = function () {  // Función anónima
  return "Función anónima";
};

echo "\nCallable:\n";
echo $callable1() . "\n";
echo $callable2() . "\n";

// 4.2 ITERABLE
// Array o objeto que implementa Traversable
// Usado en declaraciones de tipo

function procesarDatos(iterable $datos)
{
  foreach ($datos as $dato) {
    echo "$dato ";
  }
  echo "\n";
}

procesarDatos([1, 2, 3, 4]);

// ============================================
// CONVERSIÓN DE TIPOS (TYPE CASTING)
// ============================================

echo "\nConversión de tipos:\n";

$numero = "123";
$entero = (int)$numero;      // String a Integer
$flotante = (float)"3.14";   // String a Float
$texto = (string)456;        // Integer a String
$booleano = (bool)1;         // Integer a Boolean
$array = (array)$persona1;   // Object a Array

var_dump($entero);    // int(123)
var_dump($flotante);  // float(3.14)
var_dump($texto);     // string(3) "456"
var_dump($booleano);  // bool(true)

// Conversión automática (type juggling)
$resultado = "10" + 5;  // PHP convierte "10" a 10
echo "10 + 5 = $resultado\n";  // 15

// ============================================
// VERIFICACIÓN DE TIPOS
// ============================================

echo "\nVerificación de tipos:\n";

$variable = "Hola";

echo "is_bool: " . var_export(is_bool($variable), true) . "\n";       // false
echo "is_int: " . var_export(is_int($variable), true) . "\n";         // false
echo "is_float: " . var_export(is_float($variable), true) . "\n";     // false
echo "is_string: " . var_export(is_string($variable), true) . "\n";   // true
echo "is_array: " . var_export(is_array($variable), true) . "\n";     // false
echo "is_object: " . var_export(is_object($variable), true) . "\n";   // false
echo "is_null: " . var_export(is_null($variable), true) . "\n";       // false
echo "is_resource: " . var_export(is_resource($variable), true) . "\n"; // false
echo "is_callable: " . var_export(is_callable($variable), true) . "\n"; // false

// gettype() devuelve el tipo de la variable
echo "Tipo de variable: " . gettype($variable) . "\n";  // string

// var_dump() muestra información detallada de la variable
var_dump($variable);  // string(4) "Hola"

// ============================================
// DECLARACIÓN DE TIPOS (PHP 7+)
// ============================================

// Modo estricto (strict types)
// declare(strict_types=1);  // Descomentar para activar

// Con strict_types, los tipos deben coincidir exactamente
function sumar(int $a, int $b): int
{
  return $a + $b;
}

echo "\nFunción con tipos declarados:\n";
echo "Suma: " . sumar(5, 10) . "\n";  // 15

// Sin strict_types, PHP convierte automáticamente
// sumar("5", "10") funcionaría sin strict_types

// Union types (PHP 8.0+)
// function procesarValor(int|float $valor): string {
//     return "Valor procesado: " . $valor;
// }

// ============================================
// BUENAS PRÁCTICAS
// ============================================

// 1. Usar declaración de tipos en funciones para mayor seguridad
// 2. Verificar tipos con is_*() antes de operaciones críticas
// 3. Tener cuidado con la conversión automática de tipos
// 4. Usar === en lugar de == para comparaciones estrictas
// 5. Inicializar variables con el tipo correcto
// 6. Documentar tipos esperados en comentarios PHPDoc

/**
 * Calcula el área de un rectángulo
 * 
 * @param float $ancho El ancho del rectángulo
 * @param float $alto El alto del rectángulo
 * @return float El área calculada
 */
function calcularArea(float $ancho, float $alto): float
{
  return $ancho * $alto;
}

echo "\nÁrea del rectángulo: " . calcularArea(5.5, 3.2) . "\n";
