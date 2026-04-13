<?php 
namespace Source\Models\Vehicle;
class Car extends Vehicle{
    private int $doors;
    private int $passengers;
    private float $trunkCapacity ;

    public function __construct(int $id, string $brand,string $model, int $year, string $fuelType, string $color, int $doors, int $passengers,float $trunkCapacity) {
        parent::__construct($id,$brand,$model,$year,$fuelType,$mileage,$color);
        $this->doors = $doors;
        $this->passengers = $passengers;
        $this->trunkCapacity = $trunkCapacity;
    }
    public function getDoors(): int{
        return $this->doors;
    }
    public function setDoors(int $doors):void{
        $this->doors=$doors;
    }
    public function getPassengers(): int{
        return $this->passengers;
    }
    public function setPassengers(int $passengers):void{
        $this->passengers=$passengers;
    }
    public function getTrunkCapacity(): float{
        return $this->trunkCapacity;
    }
    public function setTrunkCapacity(float $trunkCapacity):void{
        $this->trunkCapacity=$trunkCapacity;
    }
    
    public function openTrunk(): string{
        $trunkFormatado=number_format($this->trunkCapacity,2,',','.');
        return "{$this->getBrand()} {$this->getModel()} foi aberto. Capacidade:{$trunkFormatado}.";
    }
    
    public function show():string{
        $trunkFormatado=number_format($this->trunkCapacity,2,',','.');
        $mileageFormatado=number_format($this->getMileage(),2,',','.');
        return parent::show().
        "Portas:{$this->doors}\n".
        "Passageiros:{$this->passengers}\n".
        "Porta malas:{$trunkFormatado}";
    }
}