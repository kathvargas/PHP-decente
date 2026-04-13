<?php

require __DIR__ . "/source/autoload.php";

use source\Models\Gym\CardioWorkout;
use source\Models\Gym\StrengthWorkout;

$cardio1= new CardioWorkout(
    "lucas","katherine",30,"leve";
)
$cardio2= new CardioWorkout(
    "pedro","katherine",45,"moderada";
)

$strength1= new StrengthWorkout(
    "matheus","katherine",45,"superior";
)
$strength2= new StrengthWorkout(
    "gabriel","katherine",60,"completo";
)
$cardio1->getMemberName();
$cardio2->getBaseDuration();

$cardio1->setMemberName("manu");
$cardio2->setBaseDuration(33);

$strength1->getMuscleGroup();
$strength2->getTrainerName();

$strength1->setMuscleGroup("completo");
$strength2->setTrainerName("anderson");

echo $cardio1->show()."\n";
echo $cardio2->show()."\n";
echo $strength1->show()."\n";
echo $strength2->show()."\n";

