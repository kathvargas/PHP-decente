<?php
namespace Source\Models\School;
 class Course{
    private int $id;
    private string $name;
    private string $code;
    private int $workload;
    private Teacher $teacher;

    public function __construct(int $id, string $name, string $code,int $workload, Teacher $teacher) {
        $this->id= $id;
        $this->name= $name;
        $this->code= $code;
        $this->workload= $workload;
        $this->teacher=$teacher;
    }
    public function getId(): int{
        return $this->id;
    }
    public function setId(int $id):void{
        $this->id=$id;
    }
    public function getName(): string{
        return $this->name;
    }
    public function setName(string $name):void{
        $this->name=$name;
    }
    public function getCode(): string{
        return $this->code;
    }
    public function setCode(string $code):void{
        $this->code=$code;
    }
    public function getWorkload(): int{
        return $this->workload;
    }
    public function setWorkload(int $workload):void{
        $this->workload=$workload;
    }
     public function getTeacher(): Teacher{
        return $this->teacher;
    }
    public function setTeacher(Teacher $teacher):void{
        $this->teacher=$teacher;
    }
    public function show():string{
        return "Nome da disciplina:{$this->getName()}#{$this->getId()}\n".
        "Codigo:{$this->getCode()}\n".
        "Carga Horaria:{$this->getWorkload()}\n".
        "Professor:{$this->teacher->getName()}";
    }
 }