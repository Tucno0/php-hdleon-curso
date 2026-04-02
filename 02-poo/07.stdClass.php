<?php

$beer = new stdClass();

$beer->name = "Heineken";
$beer->alcohol = 5;

print_r($beer);
echo "<br>";

$beer->country = "Netherlands";
$beer->type = "Lager";
print_r($beer);

// Convertir un array a un objeto stdClass
echo "<br>";
echo "<br>";

$arr = (array) $beer;
echo gettype($arr);
print_r($arr);

echo "<br>";
echo $arr['name'];

// Convertir un objeto stdClass a un array
echo "<br>";
$obj = (object) $arr;
echo gettype($obj);
print_r($obj);
echo "<br>";
echo $obj->name;
echo "<br>";
