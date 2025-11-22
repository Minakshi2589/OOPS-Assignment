<?php
// 3. Create a new PHP   project with three classes plus another class to test the 
// logic in your code. The main classes of the program are the following classes: 
//  Person 
//  Student 
//  Professor 
// The Student and Teacher classes inherit from the Person class. 
// The Student class will include a public Study () method that will write I'm 
// studying on the screen. 
// The Person class must have two public methods Greet () and SetAge (int 
// age) that will assign the age of the person. 
// The Teacher class will include a public Explain() method that will write I'm 
// explaining on the screen. 
// Also create a public method ShowAge() in the Student class that writes My 
// age is: x years old on the screen. 
// You must create another test class called StudentProfessorTest with a Main 
// method to do the following: 
//  Create a new Person and make him say hello 
//  Create a new Student, set an age, say hello, and display her age on the screen. 
//  Create a new Teacher, set an age, say hello and start the explanation. 


 

 
class Person {
    protected int $age;

    public function greet() {
        echo "Hello!\n";
    }

    public function setAge(int $age) {
        $this->age = $age;
    }
}

 
class Student extends Person {

    public function study() {
        echo "I'm studying\n";
    }

    public function showAge() {
        echo "My age is: {$this->age} years old\n";
    }
}

 
class Professor extends Person {

    public function explain() {
        echo "I'm explaining\n";
    }
}
 
class StudentProfessorTest {

    public static function main() {

         
        echo "---- Person ----\n";
        $p = new Person();
        $p->greet();
        echo "\n";

        
        echo "---- Student ----\n";
        $s = new Student();
        $s->setAge(20);
        $s->greet();
        $s->showAge();
        $s->study();
        echo "\n";
 
        echo "---- Professor ----\n";
        $t = new Professor();
        $t->setAge(40);
        $t->greet();
        $t->explain();
    }
}

// Run the test
StudentProfessorTest::main();

?>
