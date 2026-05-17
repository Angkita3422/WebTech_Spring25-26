<?php

$name = "";
$email = "";
$website = "";
$comment = "";
$gender = "";

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $website = $_POST["website"] ?? "";
    $comment = $_POST["comment"] ?? "";
    $gender = $_POST["gender"] ?? "";

    if(empty($name) || strlen($name) < 5)
    {
        echo "Name must be at least 5 characters <br>";
    }

    if(empty($email))
    {
        echo "Email is required <br>";
    }

    if(empty($website))
    {
        echo "Website is empty <br>";
    }

    if(empty($comment))
    {
        echo "No comment given <br>";
    }

    if(empty($gender))
    {
        echo "Gender is required <br>";
    }
}

?>