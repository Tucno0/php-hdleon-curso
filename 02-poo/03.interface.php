<?php
interface SendInterface
{
  public function send($message);
}

interface SaveInterface
{
  public function save();
}

class Document implements SendInterface, SaveInterface
{
  public function send($message)
  {
    // Logic to send the document
    echo "Sending document with message: " . $message . "\n";
  }

  public function save()
  {
    // Logic to save the document
    echo "Document saved successfully.\n";
  }
}

class BeerRepository implements SaveInterface
{
  public function save()
  {
    // Logic to save the beer
    echo "Beer saved successfully.\n";
  }
}

class SaveProcess
{
  private SaveInterface $saveManger;

  public function __construct(SaveInterface $saveManger)
  {
    $this->saveManger = $saveManger;
  }

  public function keep()
  {
    $this->saveManger->save();
  }
}

$beerRepository = new BeerRepository();
$document = new Document();

$saveProcess1 = new SaveProcess($beerRepository);
$saveProcess1->keep();

$saveProcess2 = new SaveProcess($document);
$saveProcess2->keep();
