<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

$query = "SELECT * FROM teams";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Teams - The Paddock</title>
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
            <h1>Data Teams Formula 1</h1>
            <p>Kelola Data Tim Formula 1 THE PADDOCK.</p>
        </header>

        <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>

        <a href="tambah_team.php" class="btn-tambah">Tambah Team</a>

        <br><br>

        <table>
        
            <tr>
                <th>ID</th>
                <th>Nama Team</th>
                <th>Negara</th>
                <th>Team Principal</th>
                <th>Deskripsi</th>
                <th>Logo</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1;
            while ($data = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $no++; ?></td>

                <td><?php echo $data['nama_team']; ?></td>

                <td><?php echo $data['negara']; ?></td>

                <td><?php echo $data['team_principal']; ?></td>

                <td><?php echo $data['deskripsi']; ?></td>

                <td>
                    <?php if ($data['logo'] != '') { ?>
                        <img src="../<?php echo $data['logo']; ?>" width="60">
                    <?php } ?>
                </td>

                <td>
                    <a href="edit_team.php?id=<?php echo $data['id_team']; ?>">
                        Edit
                    </a>

                    |

                    <a href="hapus_team.php?id=<?php echo $data['id_team']; ?>"
                    onclick="return confirm('Yakin ingin menghapus team ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</body>
</html>
