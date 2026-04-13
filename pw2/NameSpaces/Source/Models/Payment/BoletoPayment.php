<?php 
namespace Source\Models\Payment;
class BoletoPayment extends Payment{
   // Atributos
   private string $barCode;
   private string $dueDate;
   private float $issuanceFee;
   
    public function __construct(int $id,float $amount,string $description,string $barCode ,string $dueDate, float $issuanceFee)
    {
        parent::__construct($id,$amount,$description);
        $this->$barCode=$barCode;
        $this->$dueDate=date('Y-m-d');
        $this->$issuanceFee=$issuanceFee;
    }
    //
    public function getBarCode(): string
    {
        return $this->$barCode;
    }
    public function setBarCode(string $barCode):void{
        $this->$barCode=$barCode;
    }
    public function getDueDate(): string
    {
        return $this->$dueDate;
    }
    public function setDueDate(string $dueDate):void{
        $this->$dueDate=$dueDate;
    }
    public function getIssuanFee(): float
    {
        return $this->$issuanceFee;
    }
    public function setIssuanFee(float $issuanceFee):void{
        $this->$issuanceFee=$issuanceFee;
    }

    public function calculateFee():float{
        return $this->getIssuanFee();
    }
    public function process(): string{
        $this->status="pendente";
        $valorTotal=$this->getIssuanFee+$this->Payment->getAmount();
        return "Boleto gerado! Vencimento {$this->getDueDate()}|Valor total: R$ {$valorTotal}";
    }
    public function show(): string{
        
        $showParent=parent::show();
        $showBoleto= "Boleto codigo:".$this->getBarCode()."\n".
        "Vencimento:".$this->getDueDate()."\n".
        "Compensaçao: ate 3 dias uteis";
        return $showParent."\n".$showBoleto;
    }