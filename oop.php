<?php

class Movie {
    private $title;
    private $availableCopies;

    public function __construct($title, $availableCopies) {
        $this->title = $title;
        $this->availableCopies = max(0, (int)$availableCopies);
    }

    public function getTitle() {
        return $this->title;
    }

    public function getAvailableCopies() {
        return $this->availableCopies;
    }

    public function rentMovie() {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
            return true;
        }
        return false;
    }

    public function returnMovie() {
        $this->availableCopies++;
    }
}

class Customer {
   
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }

    public function rentMovie($movie) {
        return $movie->rentMovie();
    }

    public function returnMovie($movie) {
        $movie->returnMovie();
    }
}

$movie1 = new Movie("Inception", 4);
$movie2 = new Movie("Interstellar", 2);

$customer1 = new Customer("Alice");
$customer2 = new Customer("Bob");

if ($customer1->rentMovie($movie1)) {
    echo "{$customer1->getName()} successfully rented '{$movie1->getTitle()}'\n";
}

if ($customer2->rentMovie($movie2)) {
    echo "{$customer2->getName()} successfully rented '{$movie2->getTitle()}'\n";
}

echo "\n--- AFTER RENTAL ---\n";
echo "Available Copies of '{$movie1->getTitle()}': " . $movie1->getAvailableCopies() . "\n";
echo "Available Copies of '{$movie2->getTitle()}': " . $movie2->getAvailableCopies() . "\n";
