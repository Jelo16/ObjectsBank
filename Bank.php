<?php
include 'Account.php';
include 'Customer.php';

// Creating the accounts for our customer
// TODO: might need to add more account types later
$accounts = [
    new Account("1001", "Savings", 15000),
    new Account("1002", "Checking", -500),  // Note: this one's overdrawn
    new Account("1003", "Payroll", 25000),
    new Account("1004", "Investment", 100000)
];

// Initialize customer object
$customer = new Customer("Justin", "Solis", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyBank - Customer Accounts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <img src="images/wangan midnight.png" alt="" class="logo">
        <!-- Display customer's full name in header -->
        <h1>Welcome, <?php echo $customer->getFullName(); ?>!</h1>
    </header>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Type</th>
            <th>Balance (₱)</th>
        </tr>
        <?php 
        // Loop through all customer accounts
        foreach ($customer->getAccounts() as $account): 
        ?>
            <tr>
                <td><?php echo $account->getAccountNumber(); ?></td>
                <td><?php echo $account->getType(); ?></td>
                <?php 
                // Check if balance is positive or negative
                if ($account->getBalance() >= 0): 
                ?>
                    <td class="credit">₱<?php echo number_format($account->getBalance(), 2); ?></td>
                <?php else: ?>
                    <!-- Negative balance gets different styling -->
                    <td class="overdrawn">₱<?php echo number_format($account->getBalance(), 2); ?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>