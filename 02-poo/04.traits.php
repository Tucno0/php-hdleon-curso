<?php
trait EmailSender
{
  public function sendEmail()
  {
    echo "Sending email <br>";
  }
}

class Invoice
{
  use EmailSender;

  public function generateInvoice()
  {
    echo "Generating invoice <br>";
  }
}

$invoice = new Invoice();
$invoice->sendEmail();
