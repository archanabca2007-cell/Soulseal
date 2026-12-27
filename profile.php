
<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /soulseal/login.php");
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT guardian_name, email, created_at FROM users WHERE id = :id"
);
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: /soulseal/login.php");
    exit;
}

$progressStmt = $conn->prepare(
    "SELECT current_level, souls_collected, sacrificed_ability
     FROM player_progress WHERE user_id = :id"
);
$progressStmt->execute([':id' => $userId]);
$progress = $progressStmt->fetch();

if (!$progress) {
    $progress = [
        'current_level' => 1,
        'souls_collected' => 0,
        'sacrificed_ability' => null
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardian Profile | SOULSEAL</title>
    <link rel="stylesheet" href="/soulseal/css/profile.css">
</head>
<body>

<header class="topbar">
    <a href="/soulseal/dashboard.php" class="logo">SOULSEAL</a>
    <nav>
        <a href="/soulseal/dashboard.php">Dashboard</a>
        <a href="/soulseal/profile.php" class="active">Profile</a>
        <a href="/soulseal/logout.php">Logout</a>
    </nav>
</header>

<main class="container">

    <section class="heading">
        <p class="eyebrow">THE LAST GUARDIAN</p>
        <h1>Guardian Profile</h1>
        <p>Your identity and journey through the forest.</p>
    </section>

    <section class="profile-card">
        <div class="avatar">G</div>

        <h2><?= htmlspecialchars($user['guardian_name']) ?></h2>
        <p class="email"><?= htmlspecialchars($user['email']) ?></p>

        <div class="divider"></div>

        <div class="details">
            <div>
                <span>Guardian ID</span>
                <strong>#<?= (int)$userId ?></strong>
            </div>

            <div>
                <span>Account Created</span>
                <strong><?= date("d M Y", strtotime($user['created_at'])) ?></strong>
            </div>

            <div>
                <span>Current Level</span>
                <strong><?= (int)$progress['current_level'] ?></strong>
            </div>

            <div>
                <span>Souls Restored</span>
                <strong><?= (int)$progress['souls_collected'] ?> / 7</strong>
            </div>

            <div>
                <span>Sacrificed Ability</span>
                <strong>
                    <?= htmlspecialchars($progress['sacrificed_ability'] ?? 'None') ?>
                </strong>
            </div>
        </div>

        <a href="/soulseal/dashboard.php" class="back-button">
            BACK TO DASHBOARD
        </a>
    </section>

</main>

</body>
</html>
