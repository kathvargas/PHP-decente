<?php 
namespace Source\Models\Payment;
class PixPayment extends Payment{
   // Atributos
   private string $pixKey;
   private string $pixKeyType;
   
    public function __construct(int $id,float $amount,string $description,string $pixKey ,string $pixKeyType)
    {
        parent::__construct($id,$amount,$description);
        $this->pixKey=$pixKey;
        $this->pixKeyType=$pixKeyType;
    }
    //
    public function getPixKey(): string
    {
        return $this->pixKey;
    }
    public function setPixKey(string $pixKey):void{
        $this->pixKey=$pixKey;
    }
    public function getPixKeyType(): string
    {
        return $this->pixKeyType;
    }
    public function setPixKeyType(string $pixKeyType):void{
        $this->pixKeyType=$pixKeyType;
    }
    public function calculateFee():float{
        return 0.0;
    }
    public function process(): string{
        $this->status="aprovado";
        return "Pix aprovado instantaneamente! Chave: {$this->pixKey()} ";
    }
    public function show(): string{
        
        $showParent=parent::show();
        $showPix= "Chave pix:".$this->getPixKey()."\n".
        "Tipo da chave:".$this->getPixKeyType()."\n".
        "Compensaçao: Instantanea";
        return $showParent."\n".$showPix;
    }