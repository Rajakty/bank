<?php

include 'db.php';

$account_no = $_GET['account_no'];

$sql = "SELECT * FROM accounts 
WHERE account_no='$account_no'";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Account</title>

<style>

body {
    font-family: Arial;
    background: #f4f6f9;
}

.container {

    width: 400px;
    margin: auto;
    margin-top: 40px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 10px #ccc;

}

input {

    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #ccc;

}

button {

    width: 100%;
    padding: 12px;
    background: #ffc107;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;

}

button:hover {

    background: #e0a800;

}

</style>

</head>

<body>

<div class="container">

<h2>Edit Account</h2>

<form action="update.php" method="POST">

<input type="hidden" 
name="account_no"
value="<?php echo $row['account_no']; ?>">

<label>Name</label>

<input type="text"
name="name"
value="<?php echo $row['name']; ?>"
required>

<label>Email</label>

<input type="email"
name="email"
value="<?php echo $row['email']; ?>"
required>

<label>Phone</label>

<input type="text"
name="phone"
value="<?php echo $row['phone']; ?>"
required>

<button type="submit">

Update Account

</button>

</form>

</div>

</body>

</html>