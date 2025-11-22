<?php
// Bank Account (Encapsulation and Data Hiding) 
// Scenario: 
// You are to design a class that ensures no one can directly modify an account’s balance. 
// Task Requirements: 
//  Create a class BankAccount with: 
// o Private attributes: accountNumber, balance 
// o Public methods: deposit(amount), withdraw(amount), getBalance() 
//  Prevent direct access to balance. 
//  Validate: 
// o Deposit amount > 0 
// o Withdrawal amount ≤ balance 
//  Log every successful transaction in a list.


 

 

class BankAccount {
    private $accountNumber;
    private $balance;

    public function __construct($accountNumber, $initialBalance = 0) {
        $this->accountNumber = $accountNumber;
        $this->balance = $initialBalance;
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Deposited: $amount\n";
        } else {
            echo "Deposit must be greater than 0\n";
        }
    }

    public function withdraw($amount) {
        if ($amount <= 0) {
            echo "Withdrawal must be greater than 0\n";
        } elseif ($amount > $this->balance) {
            echo "Not enough balance\n";
        } else {
            $this->balance -= $amount;
            echo "Withdrawn: $amount\n";
        }
    }

    public function getBalance() {
        return $this->balance;
    }
}

// ------------------ Main Program ------------------

echo "Enter Account Number: ";
$accNo = trim(readline());
echo "Enter Initial Balance: ";
$initBalance = (float)readline();

$account = new BankAccount($accNo, $initBalance);

do {
    echo "\n--- Bank Menu ---\n";
    echo "1. Deposit\n";
    echo "2. Withdraw\n";
    echo "3. Check Balance\n";
    echo "4. Exit\n";
    echo "Choose an option: ";
    $choice = trim(readline());

    switch ($choice) {
        case '1':
            echo "Enter amount to deposit: ";
            $amount = (float)readline();
            $account->deposit($amount);
            break;

        case '2':
            echo "Enter amount to withdraw: ";
            $amount = (float)readline();
            $account->withdraw($amount);
            break;

        case '3':
            echo "Current Balance: " . $account->getBalance() . "\n";
            break;

        case '4':
            echo "Exiting program...\n";
            exit;

        default:
            echo "Invalid choice! Try again.\n";
    }

} while (true);

?>
