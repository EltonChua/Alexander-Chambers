<?php

if(!isset($_SESSION['role'])){
    header('Location: admin.php');
    exit();
}