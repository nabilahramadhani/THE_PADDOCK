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

$query = "SELECT * FROM drivers WHERE id_driver = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo "Data driver tidak ditemukan";
    exit();
}

$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $nama_driver = trim($_POST['nama_driver'] ?? '');
    $nomor = $_POST['nomor'] ?? '';
    $negara = trim($_POST['negara'] ?? '');
    $id_team = $_POST['id_team'] ?? '';
    $foto = trim($_POST['foto'] ?? '');

    if ($nama_driver == "" || $nomor == "" || $negara == "" || $id_team == "") {
        echo "Semua data wajib diisi!";
    } elseif (!is_numeric($nomor) || !is_numeric($id_team)) {
        echo "Nomor dan team harus valid!";
    } elseif ((int)$nomor < 0 || (int)$id_team <= 0) {
        echo "Nomor atau team tidak valid!";
    } else {

        $nomor = (int) $nomor;
        $id_team = (int) $id_team;

        $query = "UPDATE drivers SET
                  nama_driver = ?,
                  nomor = ?,
                  negara = ?,
                  id_team = ?,
                  foto = ?
                  WHERE id_driver = ?";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param(
            $stmt,
            "sisisi",
            $nama_driver,
            $nomor,
            $negara,
            $id_team,
            $foto,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: drivers.php");
            exit();
        } else {
            echo "Gagal mengubah data!";
        }
    }
}

$query_team = "SELECT * FROM teams";
$result_team = mysqli_query($conn, $query_team);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Driver - The Paddock</title>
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
            <h1>Edit Data Pembalap</h1>
            <p>Edit data pembalap Formula 1.</p>
        </header>

        <form method="POST">

            Nama Driver:<br>
            <input type="text" name="nama_driver"
            value="<?php echo htmlspecialchars($data['nama_driver']); ?>" required>
            <br><br>

            Nomor:<br>
            <input type="number" name="nomor"
            value="<?php echo htmlspecialchars($data['nomor']); ?>" required>
            <br><br>

            Negara:<br>
            <input type="text" name="negara"
            value="<?php echo htmlspecialchars($data['negara']); ?>" required>
            <br><br>

            Team:<br>
            <select name="id_team" required>
                <?php while ($team = mysqli_fetch_assoc($result_team)) { ?>
                    <option value="<?php echo $team['id_team']; ?>"
                    <?php if ($team['id_team'] == $data['id_team']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($team['nama_team']); ?>
                    </option>
                <?php } ?>
            </select>
            <br><br>

            Foto:<br>
            <input type="text" name="foto"
            value="<?php echo htmlspecialchars($data['foto']); ?>">
            <br><br>

            <button type="submit" name="update">Simpan Perubahan</button>

            <a href="drivers.php">Kembali</a>

        </form>

    </div>

</body>
</html>
