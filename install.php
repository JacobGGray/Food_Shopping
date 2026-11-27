<?php
$servername = "localhost";
$username = "root";
$password = "root";

$connection = new PDO("mysql: host = $servername", $username, $password);
$connection -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS lunches";
$connection -> exec($sql);

echo "Database created succesfully";
?>