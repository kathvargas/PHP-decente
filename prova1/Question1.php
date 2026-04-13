<?php

require __DIR__ . "/source/autoload.php";

use source\Models\Gym\Member;

echo "Membros:\n";
$member1= new Member(
    1,"kath","kathvargas@gmail.com","mensal",120.00;
)
$member2= new Member(
    2,"lucas","lucasd@gmail.com","trimestral",110.00;
)
$member1->getName();
$member1->setPlan("trimestral");

$member2->getEmail();
$member2->setName("pedro");

$custoTotal1=$member1->calculateTotalCost();
$custoTotal2=$member2->calculateTotalCost();
echo "Custo total do member1 (plano trimestral): R$ " . number_format($custoTotal1, 2, ',', '.') . "\n";
echo "Custo total do member2 (plano trimestral original): R$ " . number_format($custoTotal2, 2, ',', '.') . "\n";

echo $member1->show()."\n";
echo $member2->show()."\n";