<?php
session_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

$anime_titles = [
    "Flame Of Recca",
    "Dragon Ball Z",
    "BAKI-DOU The Invincible Samurai",
    "Jack-of-All-Trades, Party of None",
    "Jujutsu Kaisen 2nd Season",
    "There was a Cute Girl in the Hero Party, so I Tried Confessing to Her",
    "Demon Slayer: Kimetsu no Yaiba",
    "Frieren: Beyond Journey's End Season 2",
];

$images = [
    "flameofrecca.jpg",
    "dragonballz.jpg",
    "baki.jpg",
    "jack.jpg",
    "jjk.jpg",  
    "cutegirl.jpg",
    "demonslayer.jpg",
    "frieren.jpg",
];

$anime_eps = [4, 9, 11, 3, 12, 10, 2, 5];

$anime_desc = [
    "In a world filled with superpowered Quirk users, college student Kouichi Haimawari's dream is to become a hero just like the ones he so admires.",
    "Sentenced to death, ninja Gabimaru the Hollow finds himself apathetic. After leading a blood-soaked life, Gabimaru believes he deserves to die.",
    "Growing complacent with his title of World's Strongest Boy, Baki Hanma spends his days in a haze of boredom.",
    "Orn, once a skilled Swordsman, had adapted to the role of Enchanter to fill a crucial gap in the Hero Party.",
    "The year is 2006, and the halls of Tokyo Prefectural Jujutsu High School echo with the endless bickering and intense debate between two inseparable best friends.",
    "Youki died in a traffic accident and was reborn in a fantasy world! However, instead of being the hero of legends, he ended up reincarnating into an overpowered demon.",
    "Brother, are we really taking a bath together? And so began a forbidden bathing experience. My sister, a childhood friend, a man and two women, share a bathroom. After unintentionally overflowing, her sister's secret love comes out! This is a young romantic comedy that won't make you say it's over!",
    "Following the First-Class Mage Exam, the trio—elven mage Frieren, warrior Stark, and first-class mage Fern—gains access to the dangerous Northern Plateau.",
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HOMEPAGE</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    

        <!-- Navbar -->
        <nav class="navbar">
            <a href="index.php" class="navbar-brand">
                <img
                    class="navbar-logo"
                    src="ken.jpg"
                    onerror="this.style.background='#e87c1e';this.src='';"
                    alt="Logo" />
                <span class="navbar-title">CRUNCHY ROADS
                </span>
            </a>
            <div class="navbar-actions">
                <span style="color:#aaa;font-size:.9rem;margin-right:8px;">
                    Hi, <?= htmlspecialchars($_SESSION['registered_name'] ?? 'User') ?>
                </span>

                <a href="logout.php" class="btn-outline btn-logout">Logout</a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="homepage-main">
            <h2>&#127981; Latest Episodes</h2>

            <div class="anime-grid">
                <?php for ($i = 0; $i < count($anime_titles); $i++): ?>
                    <div class="anime-card">
                        <img
                            src="<?= htmlspecialchars($images[$i]) ?>"
                            alt="<?= htmlspecialchars($anime_titles[$i]) ?>" />
                        <div class="anime-card-body">
                            <h3><?= htmlspecialchars($anime_titles[$i]) ?></h3>
                            <p><?= htmlspecialchars($anime_desc[$i]) ?></p>
                        </div>
                        <div class="anime-card-footer">
                            <span class="anime-ep">Ep. <?= $anime_eps[$i] ?></span>
                            <a href="#" class="btn-watch">Watch &#9654;</a>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </main>

        <!-- Footer -->
        <footer>
            <div>Copyright &copy; 2026. All rights reserved.</div>
            <div>Designed with <span class="heart">&#9829;</span> | Computer Programming - D</div>
        </footer>
    </div>
</body>

</html>