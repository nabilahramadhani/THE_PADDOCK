<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

$id = $_GET['id'];

$query = "DELETE FROM teams WHERE id_team = '$id'";

if (mysqli_query($conn, $query)) {
    header("Location: teams.php");
    exit();
} else {
    echo "Gagal Menghapus Data: " . mysqli_error($conn);
}
?>
