<?php

session_start();

$currentPage = basename($_SERVER['PHP_SELF']);

if(!isset($_SESSION['role'])){
    header('Location: index.php');
    exit();
}

if($_SESSION['role'] == 'admin' && $currentPage != 'admin.php'){
    header('Location: admin.php');
    exit();
}

if($_SESSION['role'] == 'pelanggan' && $currentPage != 'main.php'){
    header('Location: main.php');
    exit();
}

?>
