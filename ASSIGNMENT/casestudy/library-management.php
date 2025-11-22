<?php
// Case Study: Library Management System (with Inheritance) 
// In this case study, we will extend the Library Management System from the previous 
// case study by introducing inheritance. We will create a base class called Item and 
// derive two classes, Book and Magazine, from it. The Book and Magazine classes 
// will inherit the common properties and methods from the Item class and add their 
// own specific properties and methods.

 

 
class Item {
    public $Title;
    public $Author;
    public $Availability;

    public function __construct($title, $author, $availability = true) {
        $this->Title = $title;
        $this->Author = $author;
        $this->Availability = $availability;
    }

    public function BorrowItem() {
        if ($this->Availability) {
            $this->Availability = false;
            echo "Item borrowed successfully.\n";
        } else {
            echo "Item is not available for borrowing.\n";
        }
    }

    public function ReturnItem() {
        $this->Availability = true;
        echo "Item returned successfully.\n";
    }

    public function DisplayItemDetails() {
        echo "Title: " . $this->Title . "\n";
        echo "Author: " . $this->Author . "\n";
        echo "Availability: " . ($this->Availability ? "Available" : "Not Available") . "\n";
    }
}
 class Book extends Item {
    public $Genre;

    public function __construct($title, $author, $genre, $availability = true) {
        parent::__construct($title, $author, $availability);
        $this->Genre = $genre;
    }

    public function DisplayItemDetails() {
        parent::DisplayItemDetails();
        echo "Genre: " . $this->Genre . "\n";
    }
}

 
class Magazine extends Item {
    public $IssueNumber;

    public function __construct($title, $author, $issueNumber, $availability = true) {
        parent::__construct($title, $author, $availability);
        $this->IssueNumber = $issueNumber;
    }

    public function DisplayItemDetails() {
        parent::DisplayItemDetails();
        echo "Issue Number: " . $this->IssueNumber . "\n";
    }
}

 
class Library {
    public $Items;

    public function __construct() {
        $this->Items = [];
    }

    public function AddItem($item) {
        $this->Items[] = $item;
        echo "Item added to the library.\n";
    }

    public function RemoveItem($item) {
        $index = array_search($item, $this->Items, true);
        if ($index !== false) {
            array_splice($this->Items, $index, 1);
            echo "Item removed from the library.\n";
        } else {
            echo "Item not found in the library.\n";
        }
    }

    public function DisplayAllItems() {
        echo "Library Items:\n";
        if (count($this->Items) == 0) {
            echo "No items in the library.\n";
        } else {
            foreach ($this->Items as $item) {
                $item->DisplayItemDetails();
                echo "-----------------------------\n";
            }
        }
    }
}

 

$library = new Library();

$book1 = new Book("The Alchemist", "Paulo Coelho", "Fiction");
$book2 = new Book("Clean Code", "Robert Martin", "Programming");
$magazine1 = new Magazine("Time", "Time Editors", 202);

$library->AddItem($book1);
$library->AddItem($book2);
$library->AddItem($magazine1);

$library->DisplayAllItems();

$book1->BorrowItem();
$magazine1->BorrowItem();

$library->DisplayAllItems();

$book1->ReturnItem();

$library->DisplayAllItems();

?>

