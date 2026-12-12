
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: drivers.php");
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM drivers WHERE id_driver = '$id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Data driver tidak ditemukan";
    exit();
}

$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $nama_driver = mysqli_real_escape_string($conn, $_POST['nama_driver']);
    $nomor = $_POST['nomor'];
    $negara = mysqli_real_escape_string($conn, $_POST['negara']);
    $id_team = $_POST['id_team'];
    $foto = mysqli_real_escape_string($conn, $_POST['foto']);

    $query = "UPDATE drivers SET
              nama_driver = '$nama_driver',
              nomor = '$nomor',
              negara = '$negara',
              id_team = '$id_team',
              foto = '$foto'
              WHERE id_driver = '$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: drivers.php");
        exit();
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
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

    <h2>Edit Data Pembalap</h2>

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

        Nama Driver:<br>
        <input type="text" name="nama_driver"
        value="<?php echo $data['nama_driver']; ?>" required>
        <br><br>

        Nomor:<br>
        <input type="number" name="nomor"
        value="<?php echo $data['nomor']; ?>" required>
        <br><br>

        Negara:<br>
        <input type="text" name="negara"
        value="<?php echo $data['negara']; ?>" required>
        <br><br>

        Team:<br>
        <select name="id_team" required>

            <?php while ($team = mysqli_fetch_assoc($result_team)) { ?>

                <option value="<?php echo $team['id_team']; ?>"
                <?php if ($team['id_team'] == $data['id_team']) echo "selected"; ?>>

                    <?php echo $team['nama_team']; ?>

                </option>

            <?php } ?>

        </select>
        <br><br>

        Foto:<br>
        <input type="text" name="foto"
        value="<?php echo $data['foto']; ?>">
        <br><br>

        <button type="submit" name="update">Simpan Perubahan</button>

        <a href="drivers.php">Kembali</a>

    </form>

</body>
</html>
