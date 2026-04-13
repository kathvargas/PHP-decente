<?php

namespace source\Models\Gym;

abstract class Workout
{
    protected string $memberName;
    protected string $trainerName;
    protected int $baseDuration;

    public function __construct(string $memberName, string $trainerName, int $baseDuration) {
        $this->memberName = $memberName;
        $this->trainerName = $trainerName;
        $this->baseDuration = $baseDuration;
    }
    public function getMemberName(): string{
        return $this->memberName;
    }
    public function setMemberName(string $memberName):void{
        $this->memberName=$memberName;
    }
    public function getTrainerName(): string{
        return $this->trainerName;
    }
    public function setTrainerName(string $trainerName):void{
        $this->trainerName=$trainerName;
    }
    public function getBaseDuration(): int{
        return $this->baseDuration;
    }
    public function setBaseDuration(int $baseDuration):void{
        $this->baseDuration=$baseDuration;
    }
    abstract public function calculateCalories(): float;
    abstract public function estimateDuration(): int;

    public function show(): string{
        $calorias=$this->calculateCalories();
        $caloriasFormatadas=number_format($calorias,2,',','.');
        $duracaoTotal=$this->estimateDuration();

        return "Treino: CardioWorkout\n".
        "Aluno: {$this->memberName}|{$this->treinerName}\n".
        "Duraçao Base:{$this->baseDuration} minutos\n".
        "Calorias queimadas:{$caloriasFormatadas} kcal\n".
        "Dutraçao total estimada:{$duracaoTotal} minutos";

    }
}