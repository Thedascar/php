<?php
class Customer
{
    public string $forename;
    public string $surname;
    public string $email;
    public string $password;
}

class Account
{
    public int    $number;
    public string $type;
    public float  $balance;
}

$customer = new Customer();
$account  = new Account();
$customer->email  = 'lcs@eg';
$customer->forename = 'Lucas';
$customer->surname = 'Ramon';
$account->balance = 1000.00;
$account->number = 15215561;
$account->type = 'Current';
?>
<?php include 'includes/header.php'; ?>
  <p>Client: <?= $customer->forename .' '. $customer->surname ?></p>
  <p>Email: <?= $customer->email ?></p>
  <p>Number: <?= $account->number?></p>
  <p>Type: <?= $account->type?></p>
  <p>Balance: $<?= $account->balance ?></p>
<?php include 'includes/footer.php'; ?>