<?php

namespace source\Models\Gym;

class Member
{
    private int $id;
    private string $name;
    private string $email;
    private string $plan;
    private float $monthlyFee;

    public function __construct(int $id, string $name, string $email, string $plan, float $monthlyFee) {
    $this->id=$id;
    $this->name=$name;
    $this->email=$email;
    $this->plan=$plan;
    $this->monthlyFee=$monthlyFee;
    }
    public function getId(): int{
        return $this->id;
    }
    public function setId(int $id):void{
        $this->id=$id;
    }
    public function getName(): string{
        return $this->name;
    }
    public function setName(string $name):void{
        $this->name=$name;
    }
    public function getEmail(): string{
        return $this->email;
    }
    public function setEmail(string $email):void{
        $this->email=$email;
    }
    public function getPlan(): string{
        return $this->plan;
    }
    public function setPlan(string $plan):void{
        $this->plan=$plan;
    }
    public function getMonthlyFee(): float{
        return $this->monthlyFee ;
    }
    public function setMonthlyFee (float $monthlyFee):void{
        $this->monthlyFee =$monthlyFee ;
    }
    public function calculateTotalCost(): float{
        if($this->plan==='mensal'){
            return $this->monthlyFee*1;
        } elseif($this->plan==='trimestral'){
            return $this->monthlyFee*3*0.90;
        } elseif($this-plan==='anual'){
            return $this->monthlyFee*12*0.75;
        } else{
            return 0.0;
        }
    }
    public function show(): string{
        $custoTotal=calculateTotalCost();
        $mensalidadeFormatada=number_format($this->monthlyFee,2,',','.');
        $custoTotalFormatado=number_format($custoTotal,2,',','.');
        return "Membro: {$this->id}-{$this->name}\n".
        "Email:{$this->email}\n".
        "Plano:{$this->plan}\n".
        "Mensalidade:{$mensalidadeFormatada}\n".
        "Custo total:R$ {$custoTotalFormatado}";
    }

}