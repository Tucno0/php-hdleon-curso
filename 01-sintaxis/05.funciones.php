<?php
hi("Jhampier");
echo add(10, 10);

function hi($name)
{
  echo "Hola $name";
}

function add(int $a, int $b): int
{
  $result = $a + $b;
  return $result;
}
