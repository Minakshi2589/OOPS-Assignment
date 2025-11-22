<?php
// 4. Create a PHP program to manage a photo book using object-oriented 
// programming. 
// To start, create a class called PhotoBook with a private attribute numPages of 
// type int . It must also have a public method GetNumberPages that will return 
// the number of photo book pages. 
// The default constructor will create an album with 16 pages. There will be an 
// additional constructor, with which we can specify the number of pages we 
// want in the album. 
// There is also a BigPhotoBook class whose constructor will create an album with 
// 64 pages. 
// Finally create a PhotoBookTest class to perform the following actions: 
//  Create a default photo book and show the number of pages 
//  Create a photo book with 24 pages and show the number of pages 
//  Create a large photo book and show the number of pages


class PhotoBook{
    private int $numPages;

    public function __construct(int $pages){
        $this->numPages=$pages;
    }
   public function getNumberPages(): int {
        return $this->numPages;
    }
}
class BigPhotoBook extends PhotoBook {
    
    // Creates album with 64 pages
    public function __construct() {
        parent::__construct(64);
    }
}
class PhotoBookTest {

    public static function main() {

       
        echo "---- Default PhotoBook ----\n";
        $defaultBook = new PhotoBook(18);
        echo "Pages: " . $defaultBook->getNumberPages() . "\n\n";

         
        echo "---- Custom PhotoBook (24 pages) ----\n";
        $customBook = new PhotoBook(24);
        echo "Pages: " . $customBook->getNumberPages() . "\n\n";

        
        echo "---- Big PhotoBook ----\n";
        $bigBook = new BigPhotoBook();
        echo "Pages: " . $bigBook->getNumberPages() . "\n";
    }
}
 
PhotoBookTest::main();


?>