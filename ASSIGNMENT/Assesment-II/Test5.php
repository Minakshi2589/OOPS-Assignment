<?php
// 5. Create a PHP program that prompts the user for three names of people and 
// stores them in an array of Person-type objects. There will be two people of 
// the Student type and one person of the Teacher type. 
// To do this, create a Person class that has a Name property of type string , a 
// constructor that receives the name as a parameter and overrides the ToString 
// () method. 
// Then create two more classes that inherit from the Person class, they will be 
// called Student and Teacher. The Student class has a Study method that writes 
// by console that the student is studying. The Teacher class will have an Explain 
// method that writes to the console that the teacher is explaining. Remember 
// to also create two constructors on the child classes that call the parent 
// constructor of the Person class. 
// End the program by reading the people (the teacher and the students) and 
// execute the Explain and Study methods.
 

 
 

 
class Person {
    protected string $name;

    public function __construct(string $name) {
        $this->name = $name;
    }
 
    public function __toString() {
        return $this->name;
    }

 
    public function work() {
       
    }
}


class Student extends Person {

    public function __construct(string $name) {
        parent::__construct($name);
    }

    public function study() {
        echo $this->name . " is studying\n";
    }

   
    public function work() {
        $this->study();
    }
}

 
class Teacher extends Person {

    public function __construct(string $name) {
        parent::__construct($name);
    }

    public function explain() {
        echo $this->name . " is explaining\n";
    }

    // Override work()
    public function work() {
        $this->explain();
    }
}
 

echo "Enter name of Student 1: ";
$student1 = new Student(trim(readline()));

echo "Enter name of Student 2: ";
$student2 = new Student(trim(readline()));

echo "Enter name of Teacher: ";
$teacher = new Teacher(trim(readline()));

 
$people = [$student1, $student2, $teacher];

echo "\n--- Output ---\n";

foreach ($people as $person) {
    echo "Person: " . $person . "\n";  
    $person->work();                   
    echo "\n";
}

?>

