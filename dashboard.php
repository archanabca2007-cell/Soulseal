
<?php
session_start();

require_once __DIR__ . '/config/database.php';

// Only logged-in users can access the dashboard.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$guardianName = $_SESSION['guardian_name'] ?? 'Guardian';

// Handle logout.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    $token = $_POST['csrf_token'] ?? '';

    if (
        isset($_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $token)
    ) {
        $_SESSION = [];
        session_destroy();

        header("Location: login.php");
        exit;
    }
}

// Get this player's saved progress.
$stmt = $conn->prepare(
    "SELECT current_level, souls_collected, sacrificed_ability
     FROM player_progress
     WHERE user_id = :user_id
     LIMIT 1"
);

$stmt->execute([':user_id' => $userId]);
$progress = $stmt->fetch();

// Create progress record if it does not exist.
if (!$progress) {
    $create = $conn->prepare(
        "INSERT INTO player_progress (user_id) VALUES (:user_id)"
    );
    $create->execute([':user_id' => $userId]);

    $progress = [
        'current_level' => 1,
        'souls_collected' => 0,
        'sacrificed_ability' => null
    ];
}

$currentLevel = (int) $progress['current_level'];
$soulsCollected = (int) $progress['souls_collected'];
$sacrificedAbility = $progress['sacrificed_ability'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SOULSEAL</title>
    <link rel="stylesheet" href="/soulseal/css/dashboard.css">
</head>

<body>

<header class="topbar">
    <a href="dashboard.php" class="logo">SOULSEAL</a>

    <nav>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="profile.php">Profile</a>

       <form method="POST" action="/soulseal/logout.php" class="logout-form">
    <button type="submit" class="logout-button">Logout</button>
</form>
    </nav>
</header>

<main class="dashboard-container">

    <section class="welcome-section">
        <div>
            <p class="eyebrow">THE FOREST AWAITS</p>

            <h1>Welcome, Guardian
                <span><?= htmlspecialchars($guardianName, ENT_QUOTES, 'UTF-8') ?></span>
            </h1>

            <p class="welcome-text">
                Your journey is not over. The forest remembers every choice you make.
            </p>
        </div>
    </section>

    <section class="story-card">
        <div class="story-content">
            <p class="eyebrow">YOUR JOURNEY BEGINS</p>
            <h2>THE AWAKENING</h2>

            <p>
                Enter the Verdant Forest, uncover its hidden paths,
                face the Forest Beast and discover the truth behind
                the lost Soul.
            </p>

            <a href="level1.php" class="primary-button">
                BEGIN YOUR JOURNEY
            </a>
        </div>
    </section>

    <section class="stats-section">

        <div class="stat-card">
            <p>Current Level</p>
            <h2><?= $currentLevel ?></h2>
            <span>The Awakening</span>
        </div>

        <div class="stat-card">
            <p>Souls Restored</p>
            <h2><?= $soulsCollected ?> / 7</h2>
            <span>Your journey's progress</span>
        </div>

        <div class="stat-card">
            <p>Guardian Sacrifice</p>
            <h2 class="sacrifice-value">
                <?= $sacrificedAbility
                    ? htmlspecialchars($sacrificedAbility, ENT_QUOTES, 'UTF-8')
                    : 'None' ?>
            </h2>
            <span>Power given for a Soul</span>
        </div>

    </section>

    <section class="world-section">
        <div class="section-heading">
            <p class="eyebrow">EXPLORE THE WORLD</p>
            <h2>Your Adventure</h2>
        </div>

        <div class="world-card">
            <div>
                <h3>01 — Verdant Forest</h3>
                <p>
                    Explore ancient ruins, discover hidden secrets
                    and face the challenges of the forest.
                </p>
                <span class="status">Your first world</span>
            </div>

            <a href="level1.php" class="secondary-button">
                Explore World
            </a>
        </div>
    </section>

    <footer>
        <p>SOULSEAL: Rise of the Last Guardian</p>
        <p>A Game of Sacrifice and Redemption</p>
    </footer>

</main>

</body>
</html>
