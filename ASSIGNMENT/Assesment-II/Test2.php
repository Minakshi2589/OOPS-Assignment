<?php
// 2. Create a PHP program that prompts the user for three names of people and 
// stores them in an array of Person-type objects. To do this, first create a 
// Person class that has a Name property of type string , a constructor that 
// receives the name as a parameter, a destructor that assigns the name to 
// empty and overwrites the ToString () method. 
// End the program by reading the people and executing the ToString () 
// method on screen.

 

class Person {
    private string $name;
 
    public function __construct($name) {
        $this->name = $name;
    }
 
    public function __destruct() {
        $this->name = "";
    }

  
    public function __toString() {
        return $this->name;
    }
}

$persons = [];
 
for ($i = 1; $i <= 3; $i++) {
    $name = readline("Enter name of person $i: ");
    $persons[] = new Person($name);
}

 
echo "\n--- List of People ---\n";
foreach ($persons as $person) {
    echo $person . "\n";   // __toString() is called automatically
}

?>


?>