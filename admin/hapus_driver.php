<?php
session_start();

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

$id = $_GET['id'];

$query = "DELETE FROM drivers WHERE id_driver = '$id'";

if (mysqli_query($conn, $query)) {
    header("Location: drivers.php");
    exit();
} else {
    echo "Gagal Menghapus Data: " . mysqli_error($conn);
}
?>