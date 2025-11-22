<?php
//  Vehicle Rental Management System 
// Scenario: 
// A vehicle rental company rents out cars, bikes, and trucks. Each vehicle type has a different rate structure. 
// Task Requirements: 
//  Create an abstract base class Vehicle with attributes like vehicleNumber, brand, and baseRate. 
//  Add an abstract method calculateRent(hours). 
//  Implement subclasses: 
// o Car: ₹200 per hour 
// o Bike: ₹50 per hour 
// o Truck: ₹500 per hour 
//  Write a driver code that takes the type of vehicle and hours rented, then calculates and displays the totalb rent 



 
 
abstract class Vehicle {
    public $vehicleNumber;
    public $brand;
    protected $rate;  

    public function __construct($vehicleNumber, $brand) {
        $this->vehicleNumber = $vehicleNumber;
        $this->brand = $brand;
    }

    
    abstract public function calculateRent($hours);
}
 
class Car extends Vehicle {
    public function __construct($vehicleNumber, $brand) {
        parent::__construct($vehicleNumber, $brand);
        $this->rate = 200;
    }

    public function calculateRent($hours) {
        return $this->rate * $hours;
    }
}

 
class Bike extends Vehicle {
    public function __construct($vehicleNumber, $brand) {
        parent::__construct($vehicleNumber, $brand);
        $this->rate = 50;
    }

    public function calculateRent($hours) {
        return $this->rate * $hours;
    }
}

 
class Truck extends Vehicle {
    public function __construct($vehicleNumber, $brand) {
        parent::__construct($vehicleNumber, $brand);
        $this->rate = 500;
    }

    public function calculateRent($hours) {
        return $this->rate * $hours;
    }
}

 

echo "Enter Vehicle Type (Car/Bike/Truck): ";
$type = trim(readline());

echo "Enter Vehicle Number: ";
$number = trim(readline());

echo "Enter Vehicle Brand: ";
$brand = trim(readline());

echo "Enter Hours Rented: ";
$hours = (int)readline();

 
switch (strtolower($type)) {
    case 'car':
        $vehicle = new Car($number, $brand);
        break;
    case 'bike':
        $vehicle = new Bike($number, $brand);
        break;
    case 'truck':
        $vehicle = new Truck($number, $brand);
        break;
    default:
        echo "Invalid vehicle type!\n";
        exit;
}

 
$totalRent = $vehicle->calculateRent($hours);
echo "\nTotal Rent for $type ({$vehicle->brand}, {$vehicle->vehicleNumber}) for $hours hours is: ₹$totalRent\n";

?>
