<?php
class Discount
{
  protected $discount = 0;

  public function __construct($discount)
  {
    $this->discount = $discount;
  }

  public function getDiscount($price)
  {
    echo "Se aplica descuento <br>";
    return $price * $this->discount;
  }
}

class SpecialDiscount extends Discount
{
  const SPECIAL_DISCOUNT = 0.5;

  public function getDiscount($price)
  {
    echo "Se aplica descuento especial <br>";
    return $price * self::SPECIAL_DISCOUNT;
  }
}


$discount = new SpecialDiscount(0.1);
$discountAmount = $discount->getDiscount(200);
echo "Descuento aplicado: " . $discountAmount;
