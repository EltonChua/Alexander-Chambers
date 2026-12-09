<?php
include 'dbcon.php';

if (isset($_GET['Kod_Pelanggan'])) {

    $delete = mysqli_real_escape_string($conn, trim($_GET['Kod_Pelanggan']));
    $sqlDelete = "DELETE FROM pelanggan WHERE Kod_Pelanggan = '$delete'";
    $sqlDeleteResult = mysqli_query($conn, $sqlDelete);

    if ($sqlDeleteResult && mysqli_affected_rows($conn) > 0) {
        echo "<script>alert('Data Berjaya Dipadam.'); window.location.href='status.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dipadam: " . mysqli_error($conn) . "'); window.location.href='status.php';</script>";
    }

} else {
    header("Location: status.php");
    exit();
}
?>
