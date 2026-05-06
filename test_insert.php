<?php
include 'db.php';

// make it 100% unique
$unique = time() . rand(1000,9999);

$full_name = "TEST USER " . $unique;
$email = "testuser" . $unique . "@gmail.com";
$phone = "9" . substr($unique, -9);
$username = "testuser" . $unique;
$password = "1234";
$dob = "2000-01-01";
$role = "customer";
$status = "active";

// check if email already exists (extra safety)
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if(mysqli_num_rows($check) > 0){
    die("Generated email already exists. Refresh again.");
}

// insert user
$sql1 = "INSERT INTO users (full_name, email, phone, username, password, role, dob, status)
         VALUES ('$full_name', '$email', '$phone', '$username', '$password', '$role', '$dob', '$status')";

if (mysqli_query($conn, $sql1)) {

    $user_id = mysqli_insert_id($conn);
    echo "User inserted. User ID = " . $user_id . "<br>";

    // generate unique account number
    do {
        $account_no = rand(1000000000, 9999999999);
        $checkAcc = mysqli_query($conn, "SELECT account_no FROM accounts WHERE account_no='$account_no'");
    } while($checkAcc && mysqli_num_rows($checkAcc) > 0);

    $sql2 = "INSERT INTO accounts (account_no, name, email, phone, balance, photo, user_id, username)
             VALUES ('$account_no', '$full_name', '$email', '$phone', '1000', '', '$user_id', '$username')";

    if (mysqli_query($conn, $sql2)) {
        echo "Account inserted. Account No = " . $account_no . "<br>";
        echo "Email = " . $email . "<br>";
        echo "Username = " . $username . "<br>";
    } else {
        echo "Accounts insert failed: " . mysqli_error($conn);
    }

} else {
    echo "Users insert failed: " . mysqli_error($conn);
}
?>