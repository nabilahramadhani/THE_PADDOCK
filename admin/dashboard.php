<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - The Paddock</title>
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
            <h1>Selamat Datang, <?php echo $_SESSION['nama_admin']; ?>!</h1>
            <p>Anda sedang berada di halaman dashboard THE PADDOCK.</p>
        </header>

        <section class="cards">

            <div class="card">
                <h3>Data Teams</h3>
                <p>Kelola Data Tim F1</p>
                <br>
                <a href="teams.php">Kelola Teams</a>
            </div>

            <div class="card">
                <h3>Data Drivers</h3>
                <p>Kelola Data Pembalap F1</p>
                <br>
                <a href="drivers.php">Kelola Drivers</a>
            </div>

        </section>

    </div>

</body>
</html>
