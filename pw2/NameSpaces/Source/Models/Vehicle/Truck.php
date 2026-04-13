<?php 
namespace Source\Models\Vehicle;
class Truck extends Vehicle{
    private float $payload;
    private int $axles ;
    private bool $hasRefrigeration  ;

    public function __construct(int $id, string $brand,string $model, int $year, string $fuelType, string $color, float $payload,int $axles , bool $hasRefrigeration ) {
        parent::__construct($id,$brand,$model,$year,$fuelType,$color);
        $this->payload  = $payload ;
        $this->axles  = $axles ;
        $this->hasRefrigeration  = $hasRefrigeration ;
    }
    public function getPayload (): float{
        return $this->payload ;
    }
    public function setPayload (float $payload ):void{
        $this->payload =$payload ;
    }
    public function getAxles (): int{
        return $this->axles ;
    }
    public function setAxles (int $axles ):void{
        $this->axles =$axles ;
    }
    public function getHasRefrigeration (): bool{
        return $this->hasRefrigeration ;
    }
    public function setHasRefrigeration (bool $hasRefrigeration ):void{
        $this->hasRefrigeration =$hasRefrigeration ;
    }
    
    public function loadCargo(float $tons): string{
        $tonsFormatado=number_format($tons,2,',','.');
        $payLoadFormatado=number_format($this->payload,2,',','.');
        if($tons<=$this->payload){
        return "{$this->getBrand()} {$this->getModel()} carregado com {$tonsFormatado} toneladas com sucesso! ";
       } else{
        return "Carga de {$tonsFormatado} toneladas excede a capacidade do {$this->getBrand()} {$this->getModel()} ({$payLoadFormatado} ton). ";
       }
        
    }
    
    public function show():string{
        $refrigeration=$this->hasRefrigeration ?"Sim":"Nao";
        $payLoadFormatado=number_format($this->payload,2,',','.');
        $mileageFormatado=number_format($this->getMileage(),2,',','.');
        return parent::show().
        "Capacidade de carga:{$payLoadFormatado}\n".
        "Eixos:{$this->axles}\n".
        "Bau refrigerado:{$refrigeration}";
    }
}