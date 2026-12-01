<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "student_clubs_db";

$connection = mysqli_connect($host, $username, $password, $dbname);

if (!$connection) {
    die("Database connection failed");
}

?>