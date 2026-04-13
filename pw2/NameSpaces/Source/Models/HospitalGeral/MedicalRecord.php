<?php 
namespace Source\Models\HospitalGeral;
class MedicalRecord{
   // Atributos
   private int $id;
   private Patient $patient;
   private Doctor $doctor;
   private string $diagnosis;
   private string $prescription ;
   private string $createdAt ;
   
    public function __construct(int $id,Patient $patient,Doctor $doctor,string $diagnosis, string $prescription, string $createdAt)
    {
        $this->id=$id;
        $this->patient=$patient;
        $this->doctor=$doctor;
        $this->diagnosis=$diagnosis;
        $this->prescription=$prescription;
        $this->createdAt=date('Y-m-d H:i:s');
    }
    //
    public function getId(): int
    {
        return $this->id;
    }
    public function getPatient(): Patient
    {
        return $this->patient;
    }
    public function getDoctor(): Doctor
    {
        return $this->doctor;
    }
    public function getDiagnosis(): string
    {
        return $this->diagnosis;
    }
    
    public function GetPrescription(): string
    {
        return $this->prescription;
    }
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    function show(): string{
        $patientName=$this->patient->getName();

        $doctorName=$this->doctor->getName();
        $doctorCrm=$this->doctor->getCrm();

        return "Prontuario# {$this->getId()}\n"
        "Patient: {$patientName}\n"
        "Doctor: {$doctorName} | {$doctorCrm}\n"
        "Data: {$this->getCreatAt()}\n"
        "Diagnosis: {$this->getDiagnosis()}\n"
        "Prescriçao:{$this->GetPrescription()}";
    }