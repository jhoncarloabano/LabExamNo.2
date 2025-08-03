<?php
session_start();

$users = [
    "4444444" => ["password" => "carlo789", "name" => "Carlo", "balance" => 8000],
    "5555555" => ["password" => "ian123", "name" => "Ian", "balance" => 5000],
    "6666666" => ["password" => "jayep321", "name" => "Jayep", "balance" => 4000],
];

class BankAccount {
    private $accountNumber;
    private $owner;
    private $balance;

    public function __construct($accountNumber, $owner, $balance = 0) {
        $this->accountNumber = $accountNumber;
        $this->owner = $owner;
        $this->balance = $balance;
    }

    public function getAccountNumber() {
        return $this->accountNumber;
    }

    public function getOwner() {
        return $this->owner;
    }

    public function getBalance() {
        return $this->balance;
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Deposited ₱$amount. New balance: ₱{$this->balance}<br>";
        } else {
            echo "Invalid deposit amount.<br>";
        }
    }

    public function depositSilent($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            echo "Withdrew ₱$amount. Remaining balance: ₱{$this->balance}<br>";
        } else {
            echo "Invalid funds.<br>";
        }
    }

    public function transfer($targetAccount, $amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            $targetAccount->depositSilent($amount);
            echo "Transferred ₱$amount to {$targetAccount->getOwner()}<br>";
        } else {
            echo "Transfer failed.<br>";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['account']) && isset($_POST['password'])) {
    $account = $_POST["account"];
    $password = $_POST["password"];

    if (isset($users[$account]) && $users[$account]["password"] === $password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['account'] = $account;
    } else {
        echo "<h3 style='color:red;'>Invalid account number or password.</h3>";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bank Login</title>
</head>
<body>
<?php if (!isset($_SESSION['logged_in'])): ?>
   
    <h2>BANK ACCESS LOGIN</h2>
    <form method="post" action="">
        <label>Account No:</label><br>
        <input type="text" name="account" required><br>

        <br><label>Password:</label><br>
        <input type="password" name="password" required><br>

        <input type="submit" value="Login">
    </form>

<?php else: ?>
    
    <?php
        $loggedAccount = $_SESSION['account'];
        $userData = $users[$loggedAccount];
        $userAccount = new BankAccount($loggedAccount, $userData['name'], $userData['balance']);

        echo "<h2>Welcome, {$userAccount->getOwner()}!</h2>";
     
        $userAccount->deposit(1500);
        $userAccount->withdraw(700);

        $targetKey = $loggedAccount === "4444444" ? "5555555" : "4444444";
        $targetData = $users[$targetKey];
        $targetAccount = new BankAccount($targetKey, $targetData['name'], $targetData['balance']);
        $userAccount->transfer($targetAccount, 1800);

        echo "Current balance: ₱" . $userAccount->getBalance() . "<br>";
    ?>
    <br>
    <form method="get" action="">
        <input type="submit" name="logout" value="Logout">
    </form>
<?php endif; ?>
</body>
</html>
