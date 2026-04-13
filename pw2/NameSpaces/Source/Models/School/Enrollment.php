<?php
namespace Source\Models\School;

class Enrollment {
     private int $id;
    private Student $student;
    private Course $course;
    private string $enrollmentDate;
    private ?float $grade;
    private string $status;

    public function __construct(int $id, Student $student, Course $course, string $enrollmentDate) {
        $this->id= $id;
        $this->student= $student;
        $this->course= $course;
        $this->enrollmentDate=date('Y-m-d');
        $this->grade=null;
        $this->status="ativa";
    }
    public function getId(): int{
        return $this->id;
    }
    public function setId(int $id):void{
        $this->id=$id;
    }
    public function getStudent(): Student{
        return $this->student;
    }
    public function setStudent(Student $student):void{
        $this->student=$student;
    }
    public function getCourse(): Course{
        return $this->course;
    }
    public function setCourse(Course $course):void{
        $this->course=$course;
    }
    public function getEnrollmentDate (): string{
        return $this->enrollmentDate;
    }
    public function setEnrollmentDate (string $enrollmentDate):void{
        $this->enrollmentDate=$enrollmentDate;
    }
     public function getGrade (): ?float{
        return $this->grade;
    }
    public function setGrade (?float $grade):void{
        $this->grade=$grade;
    }
     public function getStatus (): string{
        return $this->status;
    }
    public function setStatus (string $status):void{
        $this->status=$status;
    }
    public function approve(): bool{
        if($this->grade===null){
            return false;
        }

        if($this->grade >=6.0){
            $this->status ="concluida";
            return true;
        } else{
            $this->status="ativa";
            return false;
        }
    }
    public function show():string{
        $gradeFormatado=$this->getGrade();
        $gradeFormatado = $grade === null ? "Não lançada" : number_format($grade, 1, ',', '.');

        return "Matricula:{$this->getId()}\n".
        "Aluno:{$this->student->getName()}\n".
        "Disciplina:{$this->course->getName()}\n".
        "Data Matricula:{$this->getEnrollmentDate()}\n".
        "Nota:{$gradeFormatado}\n".
        "Status:{$this->getStatus()}";

    }
}