<?php
class Account {
    // Basic account stuff
    private $accountNumber;
    private $type;
    private $balance;

    // Setting up the account when we create it
    public function __construct($accountNumber, $type, $balance) {
        $this->accountNumber = $accountNumber;
        $this->type = $type;
        $this->balance = $balance;
    }

    // Returns account number
    public function getAccountNumber() {
        return $this->accountNumber;
    }

    public function getType() {
        return $this->type;  // Account type like Savings or Checking
    }

    // Get current balance
    public function getBalance() {
        return $this->balance;
    }

    // TODO: Need to add deposit and withdrawal functions
    // Remember to add validation for negative amounts!
    // public function deposit($amount) {
    //     $this->balance += $amount;
    // }
    
    // public function withdraw($amount) {
    //     // Check if enough balance first
    // }
}
?>