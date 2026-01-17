<?php
session_start();
unset($_SESSION['loggedin']);
header("Location: vulnerable/login.php");
exit();
?>