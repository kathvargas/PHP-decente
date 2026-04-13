<?php 
namespace Source\Models\HospitalGeral;
class Patient{
   // Atributos
   private int $id;
   private string $name;
   private string $cpf;
   private string $dateOfBirth;
   private string $bloodType;
   private array $allergies;
   
    public function __construct(int $id,string $name,string $cpf,string $dateOfBirth, string $bloodType)
    {
        $this->id=$id;
        $this->name=$name;
        $this->cpf=$cpf;
        $this->dateOfBirth=$dateOfBirth;
        $this->bloodType=$bloodType;
        $this->allergies=[];
    }
    //
    public function getId(): int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getCpf(): string
    {
        return $this->cpf;
    }
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }
    
    public function getBloodType(): string
    {
        return $this->bloodType;
    }
    public function getAllergies(): array
    {
        return $this->allergies;
    }
    function getCpfMasked(): string {
        $lastFive=substr($this->getCpf,-5);
        return "***.***.{$lastFive[0]}{$lastFive[1]}{$lastFive[2]}{$lastFive[3]}{$lastFive[4]}"
    }

    function addAllergy(string $allergy): void{
       if(!$this->hasAllergy($allergy)){
        $this->allergies[]=$allergy
       }
    }
    function hasAllergy(string $allergy): bool{
        return in_array($allergy,$this->allergies);
    }
    
    function show(): string{
        $allergiesList=empty($this->allergies)?
         "não tem nenhuma alergia" 
    : implode(", ", $this->allergies);

        return "ID# {$this->getId()}\n"
        "Patient: {$this->getName()}\n"
        "Cpf: {$this->getCpfMasked()}\n"
        "Data of birth: {$this->getDateOfbirth()}\n"
        "Blood type: {$this->getBloodType()}\n"
        "Alergias:{$allergiesList}";
    }