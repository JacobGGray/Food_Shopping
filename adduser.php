<?php
include_once("connection.php");

# CONVERT ROLE TO INT
$roles = [
    "student" => 1,
    "teacher" => 2
];
$role = $roles[$_POST["role"]];

# CREATE UNIQUE USERNAME
$baseusername = strtolower(substr($_POST["surname"], 0, 5) . "." . substr($_POST["forename"], 0, 1) . substr($_POST["surname"], 0, 1));
$ending = 0;

$statement = $connection -> prepare("
    SELECT username
    FROM tblusers
    WHERE username = :username
");

do {
    $username = $baseusername . ($ending == 0 ? "" : $ending);
    $statement -> bindParam(":username", $username);
    $statement -> execute();
    $result = $statement -> fetch(PDO::FETCH_ASSOC);
    $ending++;

    if ($ending > 99) {
        break;
    }
} while ($result);

# ADD USER TO DATABASE

$statement = $connection -> prepare("
    INSERT INTO tblusers
    (UserID, Forename, Surname, Username, Password, Year, House, Balance, Role)
    VALUES
    (NULL, :forename, :surname, :username, :password, :year, :house, :balance, :role);
");

$statement -> bindParam(":forename", $_POST["forename"]);
$statement -> bindParam(":surname", $_POST["surname"]);
$statement -> bindParam(":username", $username);
$statement -> bindParam(":password", $_POST["password"]);
$statement -> bindParam(":year", $_POST["year"]);
$statement -> bindParam(":house", $_POST["house"]);
$statement -> bindParam(":balance", $_POST["balance"]);
$statement -> bindParam(":role", $role);

$statement -> execute();
?>