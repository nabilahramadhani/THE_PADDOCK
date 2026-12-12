<header class="navbar">
    <a class="logo" href="index.php">THE<span>PADDOCK</span></a>

    <nav>
        <a class="<?= ($halaman == 'home') ? 'active' : ''; ?>" href="index.php">Home</a>
        <a class="<?= ($halaman == 'teams') ? 'active' : ''; ?>" href="teams.php">Teams</a>
        <a class="<?= ($halaman == 'drivers') ? 'active' : ''; ?>" href="drivers.php">Drivers</a>
        <a class="<?= ($halaman == 'guide') ? 'active' : ''; ?>" href="guide.php">F1 Guide</a>
    </nav>
</header>