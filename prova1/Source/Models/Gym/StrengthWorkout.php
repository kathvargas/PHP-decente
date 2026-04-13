<?php

namespace source\Models\Gym;

class StrengthWorkout extends Workout
{
  private string $muscleGroup;

    public function __construct(string $memberName, string $trainerName, int $baseDuration, string $muscleGroup ) {
    parent::__construct($memberName,$trainerName,$baseDuration);
    $this->muscleGroup  = $muscleGroup ;

    }
    public function getMuscleGroup (): string{
        return $this->muscleGroup ;
    }
    public function setMuscleGroup (string $muscleGroup ):void{
        $this->muscleGroup =$muscleGroup ;
    }
    public function calculateCalories(): float{
        if($this->muscleGroup ==='superior'){
            return $this->getBaseDuration()*6;

        } elseif($this->muscleGroup ==='inferior'){
            return $this->getBaseDuration()*7;

        } elseif($this->muscleGroup ==='completo'){
            return $this->getBaseDuration()*10;
        } 
        else{
            return 0.0;
        }
    }
    public function estimateDuration(): int{
        if($this->muscleGroup ==='superior'){
            return 45;

        } elseif($this->muscleGroup ==='inferior'){
            return 50;

        } elseif($this->muscleGroup ==='completo'){
            return 75;
        } 
        else{
            return 0;
        }
    }  
}