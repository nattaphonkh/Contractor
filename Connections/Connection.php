<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Contractor";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
   die(json_encode(array("error" => "Connection failed: " . mysqli_connect_error())));
}
    //echo "Connected successfully";

?>