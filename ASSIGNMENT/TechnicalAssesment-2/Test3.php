<?php
//  Library Management System (Composition vs Inheritance) 
// Scenario: 
// Model a small library system where members borrow books written by authors. 
// Task Requirements: 
//  Author class → name, nationality. 
//  Book class → title, ISBN, has-a relationship with Author. 
//  Member class → name, borrowedBooks (list). 
//  Methods: 
// o borrowBook(Book b) 
// o returnBook(Book b) 
//  Demonstrate composition (Book has Author) and aggregation (Member has list of Books).

 
 
class Author {
    public $name;
    public $nationality;

    public function __construct($name, $nationality) {
        $this->name = $name;
        $this->nationality = $nationality;
    }
}

 
class Book {
    public $title;
    public $isbn;
    public Author $author;  

    public function __construct($title, $isbn, Author $author) {
        $this->title = $title;
        $this->isbn = $isbn;
        $this->author = $author;
    }

    public function getInfo() {
        return "{$this->title} (ISBN: {$this->isbn}) by {$this->author->name}";
    }
}

 
class Member {
    public $name;
    public $borrowedBooks = [];  

    public function __construct($name) {
        $this->name = $name;
    }

  
    public function borrowBook(Book $book) {
        $this->borrowedBooks[] = $book;
        echo "{$this->name} borrowed \"{$book->title}\"\n";
    }

  
    public function returnBook(Book $book) {
        foreach ($this->borrowedBooks as $key => $b) {
            if ($b->isbn == $book->isbn) {
                unset($this->borrowedBooks[$key]);
                echo "{$this->name} returned \"{$book->title}\"\n";
                return;
            }
        }
        echo "{$this->name} did not borrow \"{$book->title}\"\n";
    }

    
    public function listBorrowedBooks() {
        echo "{$this->name} has borrowed:\n";
        if (empty($this->borrowedBooks)) {
            echo "  No books\n";
        } else {
            foreach ($this->borrowedBooks as $b) {
                echo "  - " . $b->getInfo() . "\n";
            }
        }
    }
}

 
$author1 = new Author("J.K. Rowling", "British");
$author2 = new Author("George Orwell", "British");

 
$book1 = new Book("Harry Potter", "ISBN123", $author1);
$book2 = new Book("1984", "ISBN456", $author2);
$book3 = new Book("Animal Farm", "ISBN789", $author2);

 
$member = new Member("Alice");

 
$member->borrowBook($book1);
$member->borrowBook($book2);

 
$member->listBorrowedBooks();

 
$member->returnBook($book2);

 
$member->listBorrowedBooks();

?>


 