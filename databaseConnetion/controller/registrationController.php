<?php

include "../model/db.php";

$name = "";
$email = "";
$password = "";
$gender = "";

$nameErr = "";
$emailErr = "";
$passwordErr = "";
$genderErr = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $gender = $_POST["gender"] ?? "";

    $db = new db();
    $connection = $db->connection();

    $isValid = true;

    if(empty($name))
    {
        $nameErr = "Name required";
        $isValid = false;
    }

    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $emailErr = "Valid email required";
        $isValid = false;
    }

    if(empty($password) || strlen($password) < 8)
    {
        $passwordErr = "Password must be 8 characters";
        $isValid = false;
    }

    if(empty($gender))
    {
        $genderErr = "Gender required";
        $isValid = false;
    }

    if($isValid)
    {
        $sqlEmail = "SELECT * FROM users WHERE email='$email'";
        $emailResult = $connection->query($sqlEmail);

        if($emailResult->num_rows > 0)
        {
            $emailErr = "Email already exists";
            $isValid = false;
        }

        $sqlName = "SELECT * FROM users WHERE name='$name'";
        $nameResult = $connection->query($sqlName);

        if($nameResult->num_rows > 0)
        {
            $nameErr = "Name already exists";
            $isValid = false;
        }
    }

    if($isValid)
    {

        $result = $db->signup($conn, "users", $name, $email, $password, $gender);

        if($result)
        {
            $_SESSION["name"] = $name;
            setcookie("name", $name, time()+3600, "/");

            $success = "Registration Successful!";
        }
        else
        {
            $error = "Database insert failed!";
        }
    }
}

?>