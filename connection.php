<?php
$_servername = "localhost";
$_username = "root";
$_password = "root";
$_databasename = "lunches";

try {
    $connection = new PDO("mysql: host=$_servername; dbname=$_databasename", $_username, $_password);
    $connection -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $error) {
    echo "Connection failed:" . $error -> getMessage() . "<br>";
}
?>