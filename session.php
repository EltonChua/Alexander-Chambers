<?php

session_start();

if(!isset($_SESSION['role'])){
    header('Location: index.php');
    exit();
}

if($_SESSION['role'] == 'admin'){
    header('Location: admin.php');
    exit();
}

if($_SESSION['role'] == 'pelanggan'){
    header('Location: pelanggan.php');
    exit();
}
?>