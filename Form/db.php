<?php
$server = "localhost";
$dbName = "codilar";
$username = "root";
$password = "";
$conn = new mysqli($server, $username, $password, $dbName);
if ($conn->connect_error) {
    die("connection to the database failed due to" . $conn->connect_error());
}
