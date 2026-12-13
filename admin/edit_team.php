<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

$id = $_GET['id'] ?? '';

if (!is_numeric($id) || $id <= 0) {
    echo "<script>alert('ID Team tidak ditemukan'); window.location='teams.php';</script>";
    exit();
}

$id = (int) $id;

$query = "SELECT * FROM teams WHERE id_team = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data Team tidak ditemukan'); window.location='teams.php';</script>";
    exit();
}

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Proses update
if (isset($_POST['update'])) {

    $nama_team = trim($_POST['nama_team'] ?? '');
    $negara = trim($_POST['negara'] ?? '');
    $team_principal = trim($_POST['team_principal'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $logo = trim($_POST['logo'] ?? '');

    if ($nama_team == '' || $negara == '' || $team_principal == '') {

        echo "<script>alert('Nama team, negara, dan team principal wajib diisi!');</script>";

    } else {

        $query = "UPDATE teams SET
            nama_team = ?,
            negara = ?,
            team_principal = ?,
            deskripsi = ?,
            logo = ?
            WHERE id_team = ?";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $nama_team,
            $negara,
            $team_principal,
            $deskripsi,
            $logo,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: teams.php");
            exit();
        } else {
            echo "Gagal Update Data: " . mysqli_error($conn);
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
    <title>Edit Team - THE PADDOCK</title>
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
            <h1>Edit Data Team</h1>
            <p>Edit data team Formula 1.</p>
        </header>

        <form method="POST">

            <label>Nama Team</label>
            <input type="text" name="nama_team"
            value="<?= htmlspecialchars($data['nama_team']); ?>" required>

            <label>Negara</label>
            <input type="text" name="negara"
            value="<?= htmlspecialchars($data['negara']); ?>" required>

            <label>Team Principal</label>
            <input type="text" name="team_principal"
            value="<?= htmlspecialchars($data['team_principal']); ?>" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi"><?= htmlspecialchars($data['deskripsi']); ?></textarea>

            <label>Logo</label>
            <input type="text" name="logo"
            value="<?= htmlspecialchars($data['logo']); ?>">

            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="teams.php">Kembali</a>

        </form>

    </div>

</body>
</html>
