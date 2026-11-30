<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "firma";

// Create Connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

//Check Connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$tajuk_sistem = "E-Janji Temu Firma Guaman Alexander Chambers";

?>