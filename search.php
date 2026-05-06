<?php

include 'db.php';

$account_no = $_POST['account_no'];

$sql = "SELECT * FROM accounts 
WHERE account_no='$account_no'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Search Result</title>

<style>

body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}

.sidebar {
    width: 230px;
    height: 100vh;
    background: white;
    position: fixed;
    border-right: 1px solid #ddd;
}

.sidebar h2 {
    text-align: center;
    padding: 20px;
    color: #007BFF;
}

.sidebar a {
    display: block;
    padding: 15px;
    color: #333;
    text-decoration: none;
}

.sidebar a:hover {
    background: #007BFF;
    color: white;
}

.main {
    margin-left: 230px;
    padding: 30px;
}

.result-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    width: 400px;
    box-shadow: 0 0 10px #ccc;
}

img {
    width: 90px;
    height: 90px;
    border-radius: 10px;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>🏦 Bank</h2>

<a href="dashboard.html">🏠 Dashboard</a>
<a href="create.html">➕ Create Account</a>
<a href="display.php">📋 Display Accounts</a>
<a href="search.html">🔍 Search Account</a>
<a href="deposit.html">💰 Deposit</a>
<a href="withdraw.html">💸 Withdraw</a>
<a href="export_pdf.php">📄 Export PDF</a>
<a href="login.html">🚪 Logout</a>

</div>

<div class="main">

<h2>Search Result</h2>

<?php

if(mysqli_num_rows($result) > 0){

$row = mysqli_fetch_assoc($result);

?>

<div class="result-card">

<p><b>Account No:</b> <?php echo $row['account_no']; ?></p>

<p><b>Name:</b> <?php echo $row['name']; ?></p>

<p><b>Email:</b> <?php echo $row['email']; ?></p>

<p><b>Phone:</b> <?php echo $row['phone']; ?></p>

<p><b>Balance:</b> ₹ <?php echo $row['balance']; ?></p>

<img src="uploads/<?php echo $row['photo']; ?>">

</div>

<?php

}
else{

echo "<h3>No Account Found</h3>";

}

?>

</div>

</body>

</html>