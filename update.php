<?php

include 'db.php';

$account_no = $_POST['account_no'];

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$sql = "UPDATE accounts SET 

name='$name',
email='$email',
phone='$phone'

WHERE account_no='$account_no'";

mysqli_query($conn,$sql);

header("Location: display.php");

?>