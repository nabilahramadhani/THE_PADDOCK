<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id == '') {
    echo "<script>alert('ID Team tidak ditemukan'); window.location='teams.php';</script>";
    exit();
}

$query = "SELECT * FROM teams WHERE id_team = '$id' LIMIT 1";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

// Cek apakah data ditemukan
if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data Team tidak ditemukan'); window.location='teams.php';</script>";
    exit();
}

$data = mysqli_fetch_assoc($result);

// Proses update
if (isset($_POST['update'])) {

$nama_team = mysqli_real_escape_string($conn, $_POST['nama_team']);
$negara = mysqli_real_escape_string($conn, $_POST['negara']);
$team_principal = mysqli_real_escape_string($conn, $_POST['team_principal']);
$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$logo = mysqli_real_escape_string($conn, $_POST['logo']);

$query = "UPDATE teams SET
        nama_team = '$nama_team',
        negara = '$negara',
        team_principal = '$team_principal',
        deskripsi = '$deskripsi',
        logo = '$logo'
        WHERE id_team = '$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: teams.php");
        exit();
    } else {
        echo "Gagal Update Data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Team - THE PADDOCK</title>
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>

    <h2>Edit Data Team F1</h2>

    <div class="sidebar">
    <!-- Menu navigasi -->
    </div>

    <div class="main-content">
    <!-- Form edit team -->
    </div>

    <div class="sidebar">
        <h2>THE PADDOCK</h2>

        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="teams.php">Teams</a></li>
            <li><a href="drivers.php">Drivers</a></li>
            <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a></li>
        </ul>
    </div>

    <form method="POST">

        <label>Nama Team</label><br>
        <input type="text" name="nama_team"
        value="<?= $data['nama_team']; ?>" required><br><br>

        <label>Negara</label><br>
        <input type="text" name="negara"
        value="<?= $data['negara']; ?>" required><br><br>

        <label>Team Principal</label><br>
        <input type="text" name="team_principal"
        value="<?= $data['team_principal']; ?>"><br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi"><?= $data['deskripsi']; ?></textarea><br><br>

        <label>Logo</label><br>
        <input type="text" name="logo"
        value="<?= $data['logo']; ?>"><br><br>

        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="teams.php">Kembali</a>

    </form>

</body>
</html>
