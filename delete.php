<?php
header('Content-Type: text/html; charset=UTF-8');
?>

<?php

include 'db.php';


$account_no = $_GET['account_no'];

$sql = "DELETE FROM accounts 
WHERE account_no='$account_no'";

mysqli_query($conn,$sql);

header("Location: display.php");

?>