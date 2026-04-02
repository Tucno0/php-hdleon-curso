<?php

// FOR
for ($i = 0; $i < 10; $i++) {
  echo "Iteration number: $i\n";
}

// WHILE
$counter = 0;
while (true) {
  if ($counter > 10) {
    break;
  }
  echo "Num: $counter";
  $counter++;
}

// DO WHILE
$i = 10;
do {
  echo "entra";
} while ($i < 10);
