<?php

session_start();
include "../model/db.php";

$email = "";
$password = "";

$emailErr = "";
$passwordErr = "";

$success = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $isValid = true;

    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $emailErr = "Valid email required";
        $isValid = false;
    }

    if(empty($password))
    {
        $passwordErr = "Password is required";
        $isValid = false;
    }

    if($isValid)
    {
        $db = new db();
        $connection = $db->connection();

        $result = $db->signin($connection, "users", $email, $password);

        if($result && $result->num_rows > 0)
        {
            $user = $result->fetch_assoc();

            $_SESSION["name"] = $user["name"];
            $_SESSION["email"] = $user["email"];

            setcookie("name", $user["name"], time()+3600, "/");

            $success = "Login Successful! Welcome " . $user["name"];
        }
        else
        {
            $error = "Invalid email or password";
        }
    }
}

?>