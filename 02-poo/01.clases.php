<?php

declare(strict_types=1);

class Sale
{
  protected float $total;
  private string $date;
  private array $concepts = [];

  public static int $count = 0;

  // En php solo se permite un constructor por clase
  public function __construct(string $date)
  {
    $this->date = $date;
    $this->total = 0;
    self::$count++;
  }

  // Destructor 
  public function __destruct()
  {
    echo "The Sale object is being destroyed.";
  }

  // Getters y Setters
  public function getTotal(): float
  {
    return $this->total;
  }

  public function getDate(): string
  {
    return $this->date;
  }

  public function setDate(string $date): void
  {
    $this->date = $date;
  }

  public function getCount(): int
  {
    return self::$count;
  }

  public function createInvoice(): void
  {
    echo "Invoice created for amount: {$this->total} on date: {$this->date}";
  }

  public static function reset()
  {
    self::$count = 0;
  }

  public function addConcept(Concept $concept): void
  {
    $this->concepts[] = $concept;
    $this->total += $concept->amount;
  }
}

class OnlineSale extends Sale
{
  public $paymentMethod;

  public function __construct(string $date, string $paymentMethod = 'credit card')
  {
    parent::__construct($date);
    $this->paymentMethod = $paymentMethod;
  }

  public function showInfo(): string
  {
    return "Online Sale with payment method: {$this->paymentMethod}";
  }
}

class Concept
{
  public string $description;
  public float | int $amount;

  public function __construct(string $description, float | int $amount)
  {
    $this->description = $description;
    $this->amount = $amount;
  }
}

$sale1 = new Sale('2024-06-15');
$concept = new Concept('Product A', 100);
$sale1->addConcept($concept);
$sale1->createInvoice();

$sale2 = new OnlineSale('2024-06-16', 'PayPal');
$sale2->createInvoice();
$sale2->addConcept(new Concept('Product B', 200));

?>

<pre>
<?php print_r($sale1); ?>

<?php echo "Total sales: " . Sale::$count; ?>

<?php print_r($sale2); ?>
</pre>