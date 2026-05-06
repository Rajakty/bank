<?php

include 'db.php';

$sql = "SELECT * FROM accounts";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

<title>Display Accounts</title>

<style>

body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}

/* Sidebar */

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

/* Main */

.main {
    margin-left: 230px;
    padding: 30px;
}

/* Table */

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th {
    background: #007BFF;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f1f1f1;
}

img {
    border-radius: 6px;
}

/* Buttons */

.edit-btn {
    background: #ffc107;
    border: none;
    padding: 6px 10px;
    border-radius: 5px;
    cursor: pointer;
}

.delete-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 6px 10px;
    border-radius: 5px;
    cursor: pointer;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>🏦 Bank</h2>

<a href="dashboard.html">🏠 Dashboard</a>
<a href="create.html">➕ Create Account</a>
<a href="display.php">📋 Display Accounts</a>
<a href="search.html">🔍 Search</a>
<a href="deposit.html">💰 Deposit</a>
<a href="withdraw.html">💸 Withdraw</a>

</div>

<div class="main">

<h2>All Bank Accounts</h2>

<table>

<tr>

<th>Account No</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Balance</th>
<th>Photo</th>
<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['account_no']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td>₹ <?php echo $row['balance']; ?></td>

<td>

<?php
if(!empty($row['photo'])){
?>

<img src="uploads/<?php echo $row['photo']; ?>"
width="60"
height="60">

<?php
}
?>

</td>

<td>

<a href="edit.php?account_no=<?php echo $row['account_no']; ?>">

<button class="edit-btn">
✏️ Edit
</button>

</a>

<a href="delete.php?account_no=<?php echo $row['account_no']; ?>"

onclick="return confirm('Are you sure to delete this account?');">

<button class="delete-btn">
🗑️ Delete
</button>

</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>