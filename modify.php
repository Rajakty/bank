<?php

include 'db.php';

$account_no = $_POST['account_no'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$balance = $_POST['balance'];

$sql = "UPDATE accounts 

SET 
name='$name',
phone='$phone',
balance='$balance'

WHERE account_no='$account_no'";

$result = mysqli_query($conn, $sql);

echo "<style>
body {
font-family: Arial;
text-align:center;
background:#f4f4f4;
}
a {
display:inline-block;
margin-top:20px;
}
</style>";

if($result) {

echo "<h2>Account Updated Successfully!</h2>";

}
else {

echo "Error: " . mysqli_error($conn);

}

echo "<br><a href='modify.html'>Update Another</a>";

mysqli_close($conn);

?>