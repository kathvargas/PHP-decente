<?php 
namespace Source\Models\Payment;
class Payment{
   // Atributos
   private int $id;
   private float $amount;
   private string $status;
   private string $description;
   private string $createdAt;
   
    public function __construct(int $id,float $amount,string $description)
    {
        $this->id=$id;
        $this->amount=$amount;
        $this->status="pendente";
        $this->description=$description;
        $this->createdAt=date('Y-m-d H:i:s');
    }
    //
    public function getId(): int
    {
        return $this->id;
    }
    public function setId(int $id):void{
        $this->id=$id;
    }
    public function getAmount(): float
    {
        return $this->amount;
    }
    public function setAmount(float $amount):void{
        $this->amount=$amount;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function setStatus(string $status):void{
        $this->status=$status;
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function setDescription(string $description):void{
        $this->description=$description;
    }
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    public function setCreatedAt(string $createdAt):void{
        $this->createdAt=$createdAt;
    }
    public function calculateFee():float{
        return 0.0;
    }
    public function process(): string{
        $this->status="aprovado";
        return "Pagamento #{$this->getId()} processado com sucesso.";
    }
    public function show(): string{
        $fee=$this->calculateFee();
        $total=$this->getAmount()+$fee;
        return "ID# {$this->getId()}\n".
        "Descriçao: {$this->getDescription()}\n".
        "Valor:" . number_format($this->amount, 2, ',', '.') . "\n" .
        "Taxa:". number_format($fee,2,',','.')."\n".
        "Valor total:". number_format($total,2,',','.')."\n".
        "Status:{$this->getStatus()}";
    }