<?php
$servername = "localhost";
$username = "root";
$password = "root";
$databasename = "lunches";

$connection = new PDO("mysql: host = $servername; databasename = $databasename", $username, $password);
$connection -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "Connected to database<br>";
?>