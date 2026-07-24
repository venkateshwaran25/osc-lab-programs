<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "feedback_db";

$conn = mysqli_connect($servername, $username, $password, $database);

if($conn)
    {
        echo"database connected";
    
    }
else{
    echo"database not connected ..";
}
?>