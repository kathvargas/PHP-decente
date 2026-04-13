<?php

require __DIR__."/../Source/autoload.php";

use source\Models\HospitalGeral\Doctor;
use source\Models\HospitalGeral\Patient;
use source\Models\HospitalGeral\MedicalRecord;

$doctor1= new Doctor(
    1, "kath","kath@email","123456","psiquiatra"
);
$doctor2= new Doctor(
    2, "Lucas","lucas@email","123456","cardiologista"
);

$patient1=new Patient(
    1,"pedro","02845859040","09/06/2008","+A"
);
$patient2=new Patient(
    2,"jose","02845859040","09/06/2008","+A"
);
$patient2->addAllergy("dipirona");

$patient3=new Patient(
    3,"leo","02845859040","09/06/2008","+A"
);

$medicalRecord1= new MedicalRecord(
    1,$patient1,$doctor1,"sarampo","remedio xxx","09/04/2000"
);
$medicalRecord2= new MedicalRecord(
    1,$patient1,$doctor2,"sarampo","remedio xxx","09/04/2000"
);
$medicalRecord3= new MedicalRecord(
    1,$patient2,$doctor1,"sarampo","remedio xxx","09/04/2000"
);
$medicalRecord4= new MedicalRecord(
    1,$patient3,$doctor2,"sarampo","remedio xxx","09/04/2000"
);
$patient1->hasAllergy();
$patient2->hasAllergy();
$patient3->hasAllergy();

echo $patient1->show();
echo $patient1->show();
echo $patient1->show();

echo $doctor1->show();
echo $doctor2->show();

echo $medicalRecord1->show();
echo $medicalRecord2->show();
echo $medicalRecord3->show();
echo $medicalRecord4->show();

