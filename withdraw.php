<?php

include 'db.php';

$account_no = $_POST['account_no'];
$amount = $_POST['amount'];

$sql = "SELECT * FROM accounts 
WHERE account_no='$account_no'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_assoc($result);

$current_balance = $row['balance'];

if($amount <= $current_balance){

$new_balance = $current_balance - $amount;

/* Update Balance */

$update = "UPDATE accounts 
SET balance='$new_balance'
WHERE account_no='$account_no'";

mysqli_query($conn,$update);

/* Insert Transaction */

$insert = "INSERT INTO transactions
(account_no,type,amount)

VALUES
('$account_no','Withdraw','$amount')";

mysqli_query($conn,$insert);

echo "<h2 style='color:green'>
Withdrawal Successful ✅
</h2>";

echo "<h3>
Remaining Balance: ₹ $new_balance
</h3>";

}
else{

echo "<h2 style='color:red'>
Insufficient Balance ❌
</h2>";

}

}
else{

echo "<h2 style='color:red'>
Account Not Found ❌
</h2>";

}

?>