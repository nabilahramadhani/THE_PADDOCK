<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

if (isset($_POST['simpan'])) {

    $nama_team = trim($_POST['nama_team'] ?? '');
    $negara = trim($_POST['negara'] ?? '');
    $team_principal = trim($_POST['team_principal'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $logo = trim($_POST['logo'] ?? '');

    if ($nama_team == '' || $negara == '' || $team_principal == '') {
        echo "<script>alert('Nama team, negara, dan team principal wajib diisi!');</script>";
    } else {

        $query = "INSERT INTO teams
        (nama_team, negara, team_principal, deskripsi, logo)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $nama_team,
            $negara,
            $team_principal,
            $deskripsi,
            $logo
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: teams.php");
            exit();
        } else {
            echo "Gagal menambahkan data: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Team - The Paddock</title>
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>

    <div class="sidebar">
        <h2>THE PADDOCK</h2>

        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="teams.php">Teams</a></li>
            <li><a href="drivers.php">Drivers</a></li>
            <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">

        <header>
            <h1>Tambah Data Team F1</h1>
            <p>Tambahkan data tim Formula 1.</p>
        </header>

        <form method="POST">

            <label>Nama Team:</label>
            <input type="text" name="nama_team" required>

            <label>Negara:</label>
            <input type="text" name="negara" required>

            <label>Team Principal:</label>
            <input type="text" name="team_principal" required>

            <label>Deskripsi:</label>
            <textarea name="deskripsi"></textarea>

            <label>Logo:</label>
            <input type="text" name="logo">

            <button type="submit" name="simpan">Simpan</button>

            <a href="teams.php">Kembali</a>

        </form>

    </div>

</body>
</html>
