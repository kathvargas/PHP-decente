<?php 
namespace Source\Models\Payment;
class CreditCardPayment extends Payment{
   // Atributos
   private string $cardLastDigits;
   private int $installmets;
   private float $feeRate;
   
    public function __construct(int $id,float $amount,string $description,string $cardLastDigits,int $installmets,float $feeRate)
    {
        parent::__construct($id,$amount,$description);
        $this->cardLastDigits=$cardLastDigits;
        $this->installmets=max(1,$installmets);
        $this->feeRate=$feeRate;
    }
    //
    public function getCardLastDigits(): string
    {
        return $this->cardLastDigits;
    }
    public function setCardLastDigits(string $cardLastDigits):void{
        $this->cardLastDigits=$cardLastDigits;
    }
    public function getInstallmets(): int
    {
        return $this->installmets;
    }
    public function setInstallmets(int $installmets):void{
        $this->installmets=max(1,$installmets);
    }
    public function getFeeRate(): float
    {
        return $this->feeRate;
    }
    public function setFeeRate(float $feeRate):void{
        $this->feeRate=$feeRate;
    }

    public function calculateFee():float{
        return $this->getAmount()*($this->getFeeRate()/100);
    }
    public function process(): string{
        $this->status="aprovado";
        $valorParcela=($this->getAmount()+$this->calculateFee())/$this->installmets;
        $valorFormatado=number_format($valorParcela,2,',','.');

        return "Cartao ****{$this->getCardLastDigits()} aprovado | {$this->getInstallmets()} x de R$ {$valorFormatado}.";
    }
    public function show(): string{
        
        $showParent=parent::show();
        $showCartao= "Cartao: ****".$this->getCardLastDigits()."\n".
        "Parcelas:".$this->getInstallmets()."\n".
        "Taxa percentual:".number_format($this->getFeeRate(),2,',','.')."%";
        return $showParent."\n".$showCartao;
    }