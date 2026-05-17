<?php

class db
{
    function connection()
    {
        $db_host = "localhost";
        $db_user = "root";
        $db_password = "";
        $db_name = "practice";

        $connection = new mysqli($db_host, $db_user, $db_password, $db_name);

        if($connection->connect_error)
        {
            die("Database connection failed: " . $connection->connect_error);
        }

        return $connection;
    }

    function signup($connection, $tablename, $name, $email, $password, $gender)
    {
        $sql = "INSERT INTO ".$tablename." (name, email, password, gender)
                VALUES ('".$name."', '".$email."', '".$password."', '".$gender."')";

        return $connection->query($sql);
    }

    function signin($connection, $tablename, $email, $password)
    {
        $sql = "SELECT * FROM ".$tablename."
                WHERE email='".$email."' AND password='".$password."'";

        return $connection->query($sql);
    }
}

?>