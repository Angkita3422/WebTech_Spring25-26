<?php

$name = "";
$email = "";
$website = "";
$comment = "";
$gender = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $website = $_POST["website"] ?? "";
    $comment = $_POST["comment"] ?? "";
    $gender = $_POST["gender"] ?? "";

    $errors = [];

    if(empty($name) || strlen($name) < 2)
    {
        $errors[] = "Name must be at least 2 characters";
    }

    if(empty($email))
    {
        $errors[] = "Email is required";
    }

    if(empty($gender))
    {
        $errors[] = "Gender is required";
    }

    if(empty($errors))
    {
        $data = [
            "name" => $name,
            "email" => $email,
            "website" => $website,
            "comment" => $comment,
            "gender" => $gender
        ];

        $file = "../data.json";

        $existingData = [];

        if(file_exists($file))
        {
            $jsonData = file_get_contents($file);
            $existingData = json_decode($jsonData, true);

            if(!is_array($existingData))
            {
                $existingData = [];
            }
        }

        $existingData[] = $data;

        file_put_contents($file, json_encode($existingData, JSON_PRETTY_PRINT));

        echo "Data saved successfully!";
    }
    else
    {
        foreach($errors as $error)
        {
            echo $error . "<br>";
        }
    }
}

?>