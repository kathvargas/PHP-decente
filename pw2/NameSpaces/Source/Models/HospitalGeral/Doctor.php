<?php 
namespace Source\Models\HospitalGeral;
class Doctor{
   // Atributos
   private int $id;
   private string $name;
   private string $email;
   private string $crm;
   private string $speciality;
   
    public function __construct(int $id,string $name,string $email,string $crm, string $speciality)
    {
        $this->id=$id;
        $this->name=$name;
        $this->email=$email;
        $this->crm=$crm;
        $this->speciality=$speciality;
    }
    //
    public function getId(): int
    {
        return $this->id;
    }
    public function setId(int $id):void{
        $this->id=$id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function setEmail(string $email):void{
        $this->email=$email;
    }
    public function getCrm(): string
    {
        return $this->crm;
    }
    
    public function getSpeciality(): string
    {
        return $this->speciality;
    }
    public function setSpeciality(string $speciality):void{
        $this->speciality=$speciality;
    }
    function show(): string{
        return "ID# {$this->getId()}\n"
        "Name: {$this->getName()}\n"
        "Speciality: {$this->getSpeciality()}\n"
        "Email: {$this->getEmail()}\n"
        "CRM: {$this->getCrm()}";
    }