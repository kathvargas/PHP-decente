<?php
require __DIR__ . "/source/autoload.php";

use source\Models\Gym\CardioWorkout;
use source\Models\Gym\StrengthWorkout;

// Instanciando objetos CardioWorkout
$cardio1 = new CardioWorkout("lucas", "katherine", 30, "leve");
$cardio2 = new CardioWorkout("pedro", "katherine", 45, "moderada");

// Instanciando objetos StrengthWorkout
$strength1 = new StrengthWorkout("matheus", "katherine", 45, "superior");
$strength2 = new StrengthWorkout("gabriel", "katherine", 60, "completo");

// ============================================
// Demonstração de getters (consulta)
// ============================================
echo "Nome do member1 (cardio1): " . $cardio1->getMemberName() . "\n";
echo "Duração base do cardio2: " . $cardio2->getBaseDuration() . " minutos\n";
echo "Grupo muscular do strength1: " . $strength1->getMuscleGroup() . "\n";
echo "Instrutor do strength2: " . $strength2->getTrainerName() . "\n";

// ============================================
// Demonstração de setters (atualização)
// ============================================
$cardio1->setMemberName("manu");
$cardio2->setBaseDuration(33);
$strength1->setMuscleGroup("completo");
$strength2->setTrainerName("anderson");

echo "\n--- Após alterações com setters ---\n";
echo "Novo nome do cardio1: " . $cardio1->getMemberName() . "\n";
echo "Nova duração base do cardio2: " . $cardio2->getBaseDuration() . " minutos\n";
echo "Novo grupo muscular do strength1: " . $strength1->getMuscleGroup() . "\n";
echo "Novo instrutor do strength2: " . $strength2->getTrainerName() . "\n";

// ============================================
// Exibindo os treinos com show()
// ============================================
echo "\n--- Fichas dos Treinos ---\n";
echo $cardio1->show() . "\n";
echo $cardio2->show() . "\n";
echo $strength1->show() . "\n";
echo $strength2->show() . "\n";
```
