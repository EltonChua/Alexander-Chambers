<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "firma_guaman";

// Create Connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

//Check Connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$tittle = "E-Janji Temu Firma Guaman Alexander Chambers";
$nama_sistem = "E-j";
$footer = "Hak Cipta"

?>