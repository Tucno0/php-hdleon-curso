<?php
// ARRAYS INDEXADOS
$names = ["Juan", 'Luis', "Pepe"];
echo $names[0];
echo $names[1];
echo $names[2];

// Agregar elementos
$names[] = "Ana";
echo $names[3];

// ARRAYS ASOCIATIVOS
$beer = [
  "name" => "Erdinger",
  "alcohol" => 8.5,
  "country" => "Alemania"
];

$beer["alcohol"] = 10;

echo $beer["country"];
echo $beer["alcohol"];

// FOR EACH
foreach ($names as $name) {
  echo $name;
}

foreach ($beer as $k => $v) {
  echo "$k - $v;";
}

// MULTIMECIONAL
$beers = [
  [
    "name" => "Erdinger",
    "alcohol" => 8.5,
    "country" => "Alemania"
  ],
  [
    "name" => "Erdinger",
    "alcohol" => 8.5,
    "country" => "Alemania"
  ],
  [
    "name" => "Erdinger",
    "alcohol" => 8.5,
    "country" => "Alemania"
  ],
  [
    "name" => "Erdinger",
    "alcohol" => 8.5,
    "country" => "Alemania"
  ],
];

foreach ($beers as $beer) {

  foreach ($beer as $k => $v) {
    echo "$k => $v";
  }
}

// FUNCIONES DE ARRAYS
echo count($beers);

array_push($names, "Maria");
array_pop($names);
array_merge($names, ["Luisa", "Carla"]);

print_r($names);
