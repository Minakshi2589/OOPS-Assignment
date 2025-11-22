<?php
// 1. Create a C# program that requests three names of people from the user 
// and stores them in an array of objects of type Person. To do this, first create 
// a Person class that has a Name property of type string and override the 
// ToString () method. 
// End the program by reading people and executing the ToString() method on 
// the screen.

class Person {
    private string $name;

    public function __construct($name) {
        $this->name = $name;   
    }

    public function __toString() {
        return $this->name;
    }
}

$n = readline("Enter number of persons: ");
$persons = [];

for ($i = 1; $i <= $n; $i++) {
    $name = readline("Enter Person name: ");
    $persons[] = new Person($name);   
}

foreach ($persons as $person) {
    echo $person . "\n";    
}

?>
