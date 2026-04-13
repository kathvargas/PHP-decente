<?php

require __DIR__ . "/../Source/autoload.php";

use source\Models\Vehicle\Car;
use source\Models\Vehicle\Motorcycle;
use source\Models\Vehicle\Truck;

echo "Veiculos\n";
//(int $id, string $brand,string $model, int $year, string $fuelType, string $color, int $doors, int $passengers,float $trunkCapacity)
$car1= new Car(
    1,"Toyota","Corolla",2012,"gasolina","blue",4,5,100;
)
$car2= new Car(
    2,"Fiat","uno",2015,"gasolina","prata",2,3,500;
)
//(int $id, string $brand,string $model, int $year, string $fuelType, string $color, int $engineCC , bool $hasSidecar )
$motor1= new Motorcycle(
    1,"Hyrox","360",2020,"gasolina","rosa",601, true;
)
$motor2= new Motorcycle(
    2,"ford","960w",2026,"gasolina","pink",590,false;
)
//int $id, string $brand,string $model, int $year, string $fuelType, string $color, float $payload,int $axles , bool $hasRefrigeration
$truck1= new Truck(
    1,"volvo","500k",2019,"diesel","white",15,6,true;
)

$car1.drive();
$car2.drive();
$motor1.drive();
$motor2.drive();
$truck1.drive();

$car1.refuel();
$car2.refuel();
$motor1.refuel();
$motor2.refuel();
$truck1.refuel();

$car1.openTrunk();
$car2.openTrunk();

$motor1.wheelie();
$motor2.wheelie();

$truck1.loadCargo();

echo $car1->show() . "\n";
echo $car2->show() . "\n";
echo $motor1->show() . "\n";
echo $motor2->show() . "\n";
echo $truck1->show() . "\n";

echo "cor do carro".$car1->getColor()."\n";
echo "cor do carro agora:".$car1->setColor("preto")."\n";