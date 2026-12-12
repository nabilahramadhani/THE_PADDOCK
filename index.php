<?php
$halaman = 'home';
include 'includes/meta.php';
include 'includes/header.php';
?>

<main>
    <section class="hero">
        <div>
            <p class="eyebrow">THE WORLD OF FORMULA 1</p>
            <h1>BUILT FOR<br><span>THE RACE.</span></h1>

            <p class="lead">
                Meet the teams, know the drivers, and get familiar with the world of formula 1.
            </p>

            <a class="button" href="teams.php">EXPLORE THE GRID</a>
        </div>

        <div class="hero-photo">
            <img src="images/f1-homepage.jpeg" alt="Formula 1 car">
            <span class="photo-placeholder"></span>
        </div>
    </section>

    <section class="section intro">
        <p class="eyebrow">WELCOME TO THE PADDOCK</p>
        <h2>Everything start<br>on the grid.</h2>

        <p>
            A simple space for F1 fans to explore the sport,
            from legendary teams to the drivers behind the wheel.
        </p>

        <div class="feature-grid">

            <a class="feature-card" href="teams.php">
                <span>01 / TEAMS</span>
                <h3>Meet the teams</h3>
                <p>Explore all 11 teams in the 2026 season.</p>
                <b>EXPLORE →</b>
            </a>

            <a class="feature-card" href="drivers.php">
                <span>02 / DRIVERS</span>
                <h3>Know the drivers</h3>
                <p>Get to know all 22 drivers and their numbers.</p>
                <b>MEET THEM →</b>
            </a>

            <a class="feature-card" href="guide.php">
                <span>03 / F1 GUIDE</span>
                <h3>Learn the basics</h3>
                <p>Understand common F1 terms and try a mini quiz.</p>
                <b>LEARN MORE →</b>
            </a>

        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>