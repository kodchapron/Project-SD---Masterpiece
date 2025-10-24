<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sale_system";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_conect_error());
}

?> 