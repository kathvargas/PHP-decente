<?php

require __DIR__ . "/../Source/autoload.php";
use source\Models\School\Teacher;
use source\Models\School\Student;
use source\Models\School\Course;
use source\Models\School\Enrollment;

// public function __construct(int $id, string $name, string $email, string $specialization)
$teacher1= new Teacher{
    1,"kath","kathvargas@gmail","matematica"
};
$teacher2= new Teacher{
    2,"lucas","lucas@gmail","fisica"
};
//public function __construct(int $id, string $name, string $email, string $registrationNumber)
$student1= new Student{
    1,"jose","jose@gmail","12"
};
$student2= new Student{
    2,"genoveva","genoveva@gmail","24"
};
$student3= new Student{
    3,"marvelindo","marvelindo@gmail","13"
};
//public function __construct(int $id, string $name, string $code,int $workload, Teacher $teacher)
$course1= new Course{
    1,"matematica","1234",40,$teacher1
};
$course2= new Course{
    2,"fisica","12345",40,$teacher2
};
//public function __construct(int $id, Student $student, Course $course, string $enrollmentDate)
$enrollment1= new Enrollment{
    1,$student1,$course1,"0908"
};
$enrollment2= new Enrollment{
    2,$student2,$course1,"0908"
};
$enrollment3= new Enrollment{
    3,$student3,$course2,"0908"
};
$enrollment4= new Enrollment{
    4,$student1,$course2,"0908"
};
$enrollment1.approve();
$enrollment2.approve();
$enrollment3.approve();
$enrollment4.approve();

echo $course1->show() . "\n";
$course1->setTeacher($teacher2);
echo $course1->show() . "\n";

echo $teacher1->show() . "\n";
echo $teacher2->show() . "\n";

echo $student1->show() . "\n";
echo $student2->show() . "\n";
echo $student3->show() . "\n";

echo $course1->show() . "\n";
echo $course2->show() . "\n";

echo $enrollment1->show() . "\n";
echo $enrollment2->show() . "\n";
echo $enrollment3->show() . "\n";
echo $enrollment4->show() . "\n";