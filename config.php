<?php
$host = "sql105.infinityfree.com";
$user = "if0_41575749";
$password = "b0X1m8BIhB";
$database = "if0_41575749_employee_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>