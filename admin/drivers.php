<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

$query = "SELECT drivers.*, teams.nama_team
          FROM drivers
          LEFT JOIN teams ON drivers.id_team = teams.id_team";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Drivers - The Paddock</title>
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
            <h1>Data Pembalap Formula 1</h1>
            <p>Kelola data pembalap THE PADDOCK.</p>
        </header>

        <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>

        <a href="tambah_driver.php" class="btn-tambah">Tambah Driver</a>

        <table>

            <tr>
                <th>ID</th>
                <th>Nama Driver</th>
                <th>Nomor</th>
                <th>Negara</th>
                <th>Team</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>

            <?php while ($data = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $data['id_driver']; ?></td>
                <td><?php echo $data['nama_driver']; ?></td>
                <td><?php echo $data['nomor']; ?></td>
                <td><?php echo $data['negara']; ?></td>
                <td><?php echo $data['nama_team']; ?></td>

                <td>
                    <?php if ($data['foto'] != '') { ?>
                        <img src="../<?php echo $data['foto']; ?>" width="80">
                    <?php } ?>
                </td>

                <td>
                    <a href="edit_driver.php?id=<?php echo $data['id_driver']; ?>">Edit</a>
                    |
                    <a href="hapus_driver.php?id=<?php echo $data['id_driver']; ?>"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</body>
</html>
