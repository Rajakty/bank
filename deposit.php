<?php
header('Content-Type: text/html; charset=UTF-8');
?>

<?php

include 'db.php';

$account_no = $_POST['account_no'];
$amount = $_POST['amount'];

/* Check Account */

$sql = "SELECT * FROM accounts 
WHERE account_no='$account_no'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_assoc($result);

$new_balance = $row['balance'] + $amount;

/* Update Balance */

$update = "UPDATE accounts 
SET balance='$new_balance'
WHERE account_no='$account_no'";

mysqli_query($conn,$update);

/* Insert Transaction */

$insert = "INSERT INTO transactions
(account_no,type,amount)

VALUES
('$account_no','Deposit','$amount')";

mysqli_query($conn,$insert);

echo "<h2 style='color:green'>
Deposit Successful ✅
</h2>";

echo "<h3>
New Balance: ₹ $new_balance
</h3>";

}
else{

echo "<h2 style='color:red'>
Account Not Found ❌
</h2>";

}

?>