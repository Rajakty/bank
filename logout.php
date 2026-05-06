<?php
session_start();
session_destroy();
header("Location: role_login.php");
exit();
?>