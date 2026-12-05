

<?php 
    class Account 
    {
        public int $number;
        public string $type;
        public float $balance;
    
    
        public function amount():float
        {
            return $this->balance;
        }
        
        public function deposit(float $amount): float
        {
            $this->balance += $amount;
            return $this->balance;
        }
        public function withdraw(float $amount): float
        {
            $this->balance -= $amount;
            return $this->balance;
        }
    }

   $account = new Account();
   $account->balance = 4564564.56; 


?>

<?php include 'includes/header.php';?>
<p>Your account have: $ <?= $account->amount() ?></p>
<p>Your new balance is: $<?= $account->deposit(50) ?>
<p>Your new balance is: $<?= $account->withdraw(75) ?></p></p>
<?php include 'includes/footer.php';?>
