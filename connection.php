<?php
$servername = "localhost";
$username = "root";
$password = "root";
$databasename = "lunches";

try {
    $connection = new PDO("mysql: host = $servername; databasename = $databasename", $username, $password);
    $connection -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to database<br>";
}
catch (PDOException $error) {
    echo "Connection failed:" . $error -> getMessage() . "<br>";
}
?>