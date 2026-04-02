<?php

class Beer
{
  public string $name;
  public string $brand;
  public float $alcohol;
  public bool $isStrong;

  public function __construct(string $name, string $brand, float $alcohol, bool $isStrong)
  {
    $this->name = $name;
    $this->brand = $brand;
    $this->alcohol = $alcohol;
    $this->isStrong = $isStrong;
  }
}

$beer = new Beer("IPA", "La Cibeles", 7.5, true);

// Convertir el objeto a JSON
$json = json_encode($beer, JSON_PRETTY_PRINT);
echo $json;

// Convertir JSON a un objeto PHP
$jsonBeer = '{
  "name": "IPA",
  "brand": "La Cibeles",
  "alcohol": 7.5,
  "isStrong": true
}';

$decodedBeer = json_decode($jsonBeer);
print_r($decodedBeer);

// Convertir Array a JSON
$arrayBeer = [
  "name" => "IPA",
  "brand" => "La Cibeles",
  "alcohol" => 7.5,
  "isStrong" => true
];

$jsonFromArray = json_encode($arrayBeer, JSON_PRETTY_PRINT);
echo $jsonFromArray;


// Convertir JSON a un Array PHP
$jsonArrayBeer = '{
  "name": "IPA",
  "brand": "La Cibeles",
  "alcohol": 7.5,
  "isStrong": true
}';

$decodedArrayBeer = json_decode($jsonArrayBeer, true);
print_r($decodedArrayBeer);
