<?php

//Define class
class Book
{
    //Define data variable
    public $tajuk;
    public $penulis;

    public function getSummary()
    {
        return "Buku: " . $this->tajuk . " | Penulis: " . $this->penulis;
    }
}

//Create Object

//1st object
$book1 = new Book();
$book1->tajuk = "Dharmawijaya";
$book1->penulis = "Asrul Effendi";

//2nd object
$book2 = new Book();
$book2->tajuk = "hero kampung talang";
$book2->penulis = "adi irman";

//Class Methods

echo $book1->getSummary() . "\n";

echo $book2->getSummary() . "\n";
