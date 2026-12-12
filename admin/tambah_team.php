
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

if (isset($_POST['simpan'])) {

    $nama_team = $_POST['nama_team'];
    $negara = $_POST['negara'];
    $team_principal = $_POST['team_principal'];
    $deskripsi = $_POST['deskripsi'];
    $logo = $_POST['logo'];

    $query = "INSERT INTO teams
    (nama_team, negara, team_principal, deskripsi, logo)
    VALUES
    ('$nama_team', '$negara', '$team_principal', '$deskripsi', '$logo')";

    if (mysqli_query($conn, $query)) {
        header("Location: teams.php");
        exit();
    } else {
        echo "Gagal Menambahkan Data: " . mysqli_error($conn);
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
            <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?')">logout</a></li>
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
