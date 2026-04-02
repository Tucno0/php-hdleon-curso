<?php

function showInfo(Product $product)
{
  print_r($product);
}

abstract class Product
{
  protected $name;
  protected $price;

  public function __construct($name, $price)
  {
    $this->name = $name;
    $this->price = $price;
  }

  abstract public function calculatePrice();

  public function getName(): string
  {
    return $this->name;
  }
}

class Beer extends Product
{
  const TAX = 0.2;

  public function __construct($name, $price)
  {
    parent::__construct($name, $price);
  }

  public function calculatePrice()
  {
    return $this->price * (1 + self::TAX);
  }
}

$beer = new Beer("Craft Beer", 5.00);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Info</title>
</head>

<body>
  <h1>Product Information</h1>
  <p><strong>Product:</strong> <?php echo $beer->getName(); ?></p>
  <p><strong>Price with Tax:</strong> $<?php echo number_format($beer->calculatePrice(), 2); ?></p>
  <pre><?php showInfo($beer); ?></pre>
</body>

</html>