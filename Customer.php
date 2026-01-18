<?php
// Customer class - basically just stores customer data and their bank accounts
class Customer {
    private $firstName;
    private $lastName;
    private $accounts = [];

    public function __construct($firstName, $lastName, $accounts) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->accounts = $accounts;
    }

    // get full name by combining first and last
    public function getFullName() {
        $name = $this->firstName . ' ' . $this->lastName;
        return $name;
    }

    public function getAccounts() {
        return $this->accounts;
    }
    
    // note: might want to add validation later for empty names
    
}
?>