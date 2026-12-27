
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /soulseal/login.php");
    exit;
}

require_once __DIR__ . "/config/database.php";

$stmt = $conn->prepare(
    "SELECT souls_collected FROM player_progress WHERE user_id = :user_id"
);
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$progress = $stmt->fetch();

$souls = $progress ? (int)$progress['souls_collected'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Awakening | SOULSEAL</title>
    <link rel="stylesheet" href="/soulseal/css/level1.css">
</head>
<body>

<header class="topbar">
    <a href="/soulseal/dashboard.php" class="logo">SOULSEAL</a>

    <nav>
        <a href="/soulseal/dashboard.php">Dashboard</a>
        <a href="/soulseal/profile.php">Profile</a>
    </nav>
</header>

<main class="level-container">

    <section class="level-content">

        <p class="eyebrow">CHAPTER 01 · VERDANT FOREST</p>

        <h1>The Awakening</h1>

        <p class="subtitle">A Game of Sacrifice and Redemption</p>

        <div class="story">
            <p>
                An ancient forest lies silent beneath a fading sky.
                Its rivers have stopped flowing, its trees are losing
                their life, and something dangerous is moving in the shadows.
            </p>

            <p>
                You are the Last Guardian. Your journey begins here.
                Explore the forest, uncover its hidden paths, solve ancient
                challenges and discover the lost Soul.
            </p>

            <p>
                But remember: restoring a Soul comes at a price.
                Every restoration demands a sacrifice from the Guardian.
            </p>
        </div>

        <div class="mission">
            <h2>Your Mission</h2>
            <ul>
                <li>Explore the Verdant Forest.</li>
                <li>Discover hidden paths and ancient secrets.</li>
                <li>Survive the forest creatures.</li>
                <li>Face the Forest Beast.</li>
                <li>Restore one lost Soul and make your sacrifice.</li>
            </ul>
        </div>

        <div class="level-status">
            <span>Souls Restored</span>
            <strong><?php echo $souls; ?> / 7</strong>
        </div>

        <a href="/soulseal/level1-game.php" class="start-button">
            ENTER THE FOREST
        </a>

        <a href="/soulseal/dashboard.php" class="back-link">
            Back to Dashboard
        </a>

    </section>

</main>

</body>
</html>
