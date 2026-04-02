<?php

$age = 1;

// IF - ELSEIF - ELSE
if ($age >= 18) {
  echo "Eres mayor de edad.";
} elseif ($age >= 13) {
  echo "Eres un adolescente.";
} else {
  echo "Eres un niño.";
}

// SWITCH
switch ($age) {
  case 0:
    echo "Recién nacido.";
    break;
  case ($age >= 1 && $age <= 12):
    echo "Niño.";
    break;
  case ($age >= 13 && $age <= 19):
    echo "Adolescente.";
    break;
  case ($age >= 20 && $age <= 64):
    echo "Adulto.";
    break;
  case ($age >= 65):
    echo "Persona mayor.";
    break;
  default:
    echo "Edad desconocida.";
    break;
}

// MATCH (PHP 8.0+)
$month = 5;
$season = match ($month) {
  12, 1, 2 => "Invierno",
  3, 4, 5 => "Primavera",
  6, 7, 8 => "Verano",
  9, 10, 11 => "Otoño",
  default => "Mes inválido",
};
echo "La estación es: $season";

$age = 70;
match (true) {  // Cambio aquí
  $age >= 0 && $age <= 12 => print("Niño."),
  $age >= 13 && $age <= 19 => print("Adolescente."),
  $age >= 20 && $age <= 64 => print("Adulto."),
  $age >= 65 => print("Persona mayor."),
  default => print("Edad desconocida."),
};

// TERNARIO
$isAdult = ($age >= 18) ? "Sí, es mayor de edad." : "No, es menor de edad.";
echo $isAdult;
