<?php
$halaman = 'teams';

include 'includes/meta.php';
include 'includes/header.php';
include 'config/koneksi.php';

$query = "SELECT * FROM teams";
$result = mysqli_query($conn, $query);
?>

<main class="section page">

    <p class="eyebrow">2026 SEASON / CONSTRUCTORS</p>

    <h1 class="page-title">THE <span>TEAMS.</span></h1>

    <p class="lead">
        Eleven teams. Twenty-two drivers. One world championship.
    </p>

    <div class="cards-grid" id="teams-list">

        <?php while ($data = mysqli_fetch_assoc($result)) { ?>

            <div class="team-card">

                <div class="team-photo">

                    <?php if (!empty($data['logo'])) { ?>

                        <img src="<?php echo $data['logo']; ?>"
                             alt="<?php echo $data['nama_team']; ?>">

                    <?php } ?>

                </div>

                <div class="card-info">

                    <h3><?php echo $data['nama_team']; ?></h3>

                    <p><?php echo $data['negara']; ?></p>

                    <p><?php echo $data['team_principal']; ?></p>

                    <p><?php echo $data['deskripsi']; ?></p>

                </div>

            </div>

        <?php } ?>

    </div>

</main>

<?php include 'includes/footer.php'; ?>