<?php
$halaman = 'drivers';

include 'includes/meta.php';
include 'includes/header.php';
include 'config/koneksi.php';

$query = "SELECT drivers.*, teams.nama_team
          FROM drivers
          LEFT JOIN teams ON drivers.id_team = teams.id_team";

$result = mysqli_query($conn, $query);
?>

<main class="section page">

    <p class="eyebrow">2026 SEASON / DRIVER LINE-UP</p>
    <h1 class="page-title">THE <span>DRIVERS.</span></h1>
    <p class="lead">Meet the drivers competing in the Formula 1 season.</p>

    <div class="driver-grid">

        <?php while ($data = mysqli_fetch_assoc($result)) { ?>

        <div class="driver-card">

            <div class="driver-photo">

                <?php if ($data['foto'] != '') { ?>
                    <img src="<?php echo $data['foto']; ?>" alt="<?php echo $data['nama_driver']; ?>">
                <?php } ?>

                <span class="driver-number">
                    <?php echo $data['nomor']; ?>
                </span>

            </div>

            <div class="card-info">

                <p class="card-kicker">
                    <?php echo $data['nama_team']; ?>
                </p>

                <h2><?php echo $data['nama_driver']; ?></h2>

                <p><?php echo $data['negara']; ?></p>

            </div>

        </div>

        <?php } ?>

    </div>

</main>

<?php include 'includes/footer.php'; ?>
