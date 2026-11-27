<?php
$servername = "localhost";
$username = "root";
$password = "root";
$databasename = "lunches";

$connection = new PDO("mysql: host = $servername", $username, $password);
$connection -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS $databasename";
$connection -> exec($sql);

echo "Database $databasename created succesfully<br>";

$sql = "USE $databasename";
$connection -> exec($sql);

echo "Using database $databasename<br>";
?>