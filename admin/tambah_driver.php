<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

if (isset($_POST['simpan'])) {

    $nama_driver = trim($_POST['nama_driver'] ?? '');
    $nomor = $_POST['nomor'] ?? '';
    $negara = trim($_POST['negara'] ?? '');
    $id_team = $_POST['id_team'] ?? '';
    $foto = trim($_POST['foto'] ?? '');

    if ($nama_driver == '' || $nomor == '' || $negara == '' || $id_team == '') {

        echo "<script>alert('Semua data wajib diisi!');</script>";

    } elseif (!is_numeric($nomor) || !is_numeric($id_team) || $nomor < 0 || $id_team <= 0) {

        echo "<script>alert('Nomor atau ID Team tidak valid!');</script>";

    } else {

        $nomor = (int) $nomor;
        $id_team = (int) $id_team;

        $query = "INSERT INTO drivers
        (nama_driver, nomor, negara, id_team, foto)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sisis",
            $nama_driver,
            $nomor,
            $negara,
            $id_team,
            $foto
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: drivers.php");
            exit();
        } else {
            echo "Gagal menambahkan data: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    }
}

$query_team = "SELECT * FROM teams";
$result_team = mysqli_query($conn, $query_team);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Driver - The Paddock</title>
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>

    <div class="sidebar">
        <h2>THE PADDOCK</h2>

        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="teams.php">Teams</a></li>
            <li><a href="drivers.php">Drivers</a></li>
            <li>
                <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                    Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">

        <header>
            <h1>Tambah Data Pembalap</h1>
            <p>Tambahkan data pembalap Formula 1.</p>
        </header>

        <form method="POST">

            <label>Nama Driver:</label>
            <input type="text" name="nama_driver" required>

            <label>Nomor:</label>
            <input type="number" name="nomor" min="0" required>

            <label>Negara:</label>
            <input type="text" name="negara" required>

            <label>Team:</label>
            <select name="id_team" required>
                <option value="">Pilih Team</option>

                <?php while ($team = mysqli_fetch_assoc($result_team)) { ?>
                    <option value="<?php echo $team['id_team']; ?>">
                        <?php echo htmlspecialchars($team['nama_team']); ?>
                    </option>
                <?php } ?>

            </select>

            <label>Foto:</label>
            <input type="text" name="foto">

            <button type="submit" name="simpan">Simpan</button>

            <a href="drivers.php">Kembali</a>

        </form>

    </div>

</body>
</html>
