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

$statement = $connection -> prepare("
    DROP TABLE IF EXISTS tblusers;
    CREATE TABLE tblusers(
        UserID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        Forename VARCHAR(20) NOT NULL,
        Surname VARCHAR(20) NOT NULL,
        Username VARCHAR(20) NOT NULL,
        Password VARCHAR(200) NOT NULL,
        Year INT(2) NOT NULL,
        House VARCHAR(20),
        Balance DECIMAL(5, 2) NOT NULL,
        Role TINYINT(1) NOT NULL
    );
");
$statement -> execute();
echo "Table users made<br>";

$statement = $connection -> prepare("
    DROP TABLE IF EXISTS tblfood;
    CREATE TABLE tblfood(
        FoodID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        Name VARCHAR(40) NOT NULL,
        Description VARCHAR(200) NOT NULL,
        Category VARCHAR(20) NOT NULL,
        Price DECIMAL(15, 2) NOT NULL
    );
");
$statement -> execute();
echo "Table food made<br>";

$statement = $connection -> prepare("
    DROP TABLE IF EXISTS tblorder;
    CREATE TABLE tblorder(
        OrderID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        StudentID INT(4) NOT NULL,
        DatePlaced DATETIME NOT NULL,
        Status VARCHAR(20) NOT NULL
    );
");
$statement -> execute();
echo "Table order made<br>";

$statement = $connection -> prepare("
    DROP TABLE IF EXISTS tblbasket;
    CREATE TABLE tblbasket(
        OrderID INT(4) NOT NULL,
        FoodID INT(4) NOT NULL,
        Quantity INT(2) NOT NULL DEFAULT 1,
        PRIMARY KEY(OrderID, FoodID)
    );
");
$statement -> execute();
echo "Table basket made<br>";
?>