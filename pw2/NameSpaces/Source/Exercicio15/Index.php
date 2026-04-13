<?php

require __DIR__ . "/../Source/autoload.php";

use source\Models\Payment\CreditCardPayment;
use source\Models\Payment\PixPayment;
use source\Models\Payment\BoletoPayment;

$credit1= new CreditCardPayment(
    1,200,"bolsa","4556",3,4;
)
$credit2= new CreditCardPayment(
    2,500,"sapato","2019",5,4.5;
)
$pix1= new PixPayment(
    1,25,"hambuerguer","91086462","cpf";
)
$pix2= new PixPayment(
    2,29,"hambuerguer duplo","kathvargas@gmail","email";
)
$boleto1= new BoletoPayment(
    1,46,"magnesio","ajdijqdoq","0906",1.5
)
$payments = [$credit1, $credit2, $pix1, $pix2, $boleto1];
foreach ($payments as $payment) {
    echo $payment->process() . "\n";
    echo $payment->show() . "\n";
}
$credit1.calculateFee();
$credit2.calculateFee();
$pix1.calculateFee();
$pix2.calculateFee();
$boleto1.calculateFee();