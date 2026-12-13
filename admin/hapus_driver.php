<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: drivers.php");
    exit();
}

$id = (int) $_GET['id'];

$query = "DELETE FROM drivers WHERE id_driver = ?";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: drivers.php");
    exit();
} else {
    echo "Gagal Menghapus Data: " . mysqli_error($conn);
}
?>