<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: teams.php");
    exit();
}

$id = (int) $_GET['id'];

$query = "DELETE FROM teams WHERE id_team = ?";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: teams.php");
    exit();
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
