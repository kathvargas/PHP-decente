<?php

namespace source\Models\Gym;

class CardioWorkout extends Workout
{
    private string $intensity;

    public function __construct(string $memberName, string $trainerName, int $baseDuration, string $intensity) {
    parent::__construct($memberName,$trainerName,$baseDuration);
    $this->intensity = $intensity;

    }
    public function getIntensity(): string{
        return $this->intensity;
    }
    public function setIntensity(string $intensity):void{
        $this->intensity=$intensity;
    }
    public function calculateCalories(): float{
        if($this->intensity==='leve'){
            return $this->getBaseDuration()*5;

        } elseif($this->intensity==='moderada'){
            return $this->getBaseDuration()*8;

        } elseif($this->intensity==='intensa'){
            return $this->getBaseDuration()*12;
        } 
        else{
            return 0.0;
        }
    }
    public function estimateDuration(): int{
        if($this->intensity==='leve'){
            return 30;

        } elseif($this->intensity==='moderada'){
            return 45;

        } elseif($this->intensity==='intensa'){
            return 60;
        } 
        else{
            return 0;
        }
    }
}