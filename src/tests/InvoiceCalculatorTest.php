<?php
use PHPUnit\Framework\TestCase;
require_once dirname(__DIR__) . '/InvoiceCalculator.php';

class InvoiceCalculatorTest extends TestCase
{
    public function testAddItemAndCalculateTotal()
    {
        $invoice = new InvoiceCalculator();
        $invoice->addItem('りんご', 100);
        $invoice->addItem('みかん', 200);
        $this->assertEquals(300, $invoice->calculateTotal());
    }

    public function testApplyDiscountWithValidCode10()
    {
        $invoice = new InvoiceCalculator();
        $invoice->addItem('りんご', 500);
        $invoice->addItem('みかん', 500);
        
        $discounted = $invoice->applyDiscount('DISCOUNT10');
        $this->assertEquals(900, $discounted);
    }

    public function testApplyDiscountWithValidCode20()
    {
        $invoice = new InvoiceCalculator();
        $invoice->addItem('りんご', 400);
        $invoice->addItem('みかん', 600);

        $discounted = $invoice->applyDiscount('DISCOUNT20');
        $this->assertEquals(800, $discounted);
    }

    public function testApplyDiscountWithInvalidCode()
    {
        $invoice = new InvoiceCalculator();
        $invoice->addItem('りんご', 1000);

        $this->expectException(Exception::class);
        $invoice->applyDiscount('INVALIDCODE');
    }
}
?>

