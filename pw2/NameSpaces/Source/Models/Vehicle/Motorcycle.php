<?php 
namespace Source\Models\Vehicle;
class Motorcycle extends Vehicle{
    private int $engineCC ;
    private bool $hasSidecar ;

    public function __construct(int $id, string $brand,string $model, int $year, string $fuelType, string $color, int $engineCC , bool $hasSidecar ) {
        parent::__construct($id,$brand,$model,$year,$fuelType,$color);
        $this->engineCC  = $engineCC ;
        $this->hasSidecar  = $hasSidecar ;
    }
    public function getEngineCC (): int{
        return $this->engineCC ;
    }
    public function setEngineCC (int $engineCC ):void{
        $this->engineCC =$engineCC ;
    }
    public function getHasSidecar (): bool{
        return $this->hasSidecar ;
    }
    public function setHasSidecar (bool $hasSidecar ):void{
        $this->hasSidecar =$hasSidecar ;
    }
    
    public function wheelie(): string{
        if($this->engineCC>=600){
        return "{$this->getBrand()} {$this->getModel()} está fazendo um wheeling!. ";
       } else{
        return "{$this->getBrand()} {$this->getModel()} não tem potência para wheeling. ";
       }
        
    }
    
    public function show():string{
        $sidecar=$this->hasSidecar ?"Sim":"Nao";
        $mileageFormatado=number_format($this->getMileage(),2,',','.');
        return parent::show().
        "Cilindrada:{$this->engineCC}\n".
        "Sidecar:{$sidecar}";
    }
}