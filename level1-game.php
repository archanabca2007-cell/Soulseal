
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /soulseal/login.php");
    exit;
}

require_once __DIR__ . "/config/database.php";

$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT current_level, souls_collected, sacrificed_ability
     FROM player_progress
     WHERE user_id = :user_id"
);
$stmt->execute(['user_id' => $userId]);
$progress = $stmt->fetch();

if (!$progress) {
    $insert = $conn->prepare(
        "INSERT INTO player_progress (user_id) VALUES (:user_id)"
    );
    $insert->execute(['user_id' => $userId]);

    $progress = [
        'current_level' => 1,
        'souls_collected' => 0,
        'sacrificed_ability' => null
    ];
}

$souls = (int) $progress['souls_collected'];
$guardianName = $_SESSION['guardian_name'] ?? 'Guardian';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Awakening - SOULSEAL</title>
    <link rel="stylesheet" href="/soulseal/css/game.css">
</head>

<body>

<div class="game-container"
     id="gameRoot"
     data-user-id="<?php echo $userId; ?>"
     data-souls="<?php echo $souls; ?>">

    <header class="game-header">
        <div class="game-logo">SOULSEAL</div>

        <div class="player-info">
            <span>Guardian: <?php echo htmlspecialchars($guardianName); ?></span>
            <span>Level 01 - The Awakening</span>
        </div>

        <a href="/soulseal/dashboard.php" class="exit-button">
            Exit Game
        </a>
    </header>

    <main class="game-layout">

        <section class="game-screen">

            <div class="world-viewport" id="worldViewport">

                <div class="world" id="gameWorld">

                    <!-- Forest trees -->
                    <div class="forest-decoration tree tree-one"></div>
                    <div class="forest-decoration tree tree-two"></div>
                    <div class="forest-decoration tree tree-three"></div>
                    <div class="forest-decoration tree tree-four"></div>
                    <div class="forest-decoration tree tree-five"></div>
                    <div class="forest-decoration tree tree-six"></div>
                    <div class="forest-decoration tree tree-seven"></div>
                    <div class="forest-decoration tree tree-eight"></div>

                    <!-- Rocks -->
                    <div class="forest-decoration rock rock-one"></div>
                    <div class="forest-decoration rock rock-two"></div>
                    <div class="forest-decoration rock rock-three"></div>
                    <div class="forest-decoration rock rock-four"></div>

                    <!-- Forest paths -->
                    <div class="path"></div>
                    <div class="forest-path path-two"></div>
                    <div class="forest-path path-three"></div>

                    <!-- River -->
                    <div class="river"></div>
                    <div class="river-bank"></div>

                    <!-- Wooden bridge -->
                    <div class="wooden-bridge">
                        <div class="bridge-plank"></div>
                        <div class="bridge-plank"></div>
                        <div class="bridge-plank"></div>
                        <div class="bridge-plank"></div>
                        <div class="bridge-plank"></div>
                        <div class="bridge-plank"></div>
                    </div>

                    <!-- Cave entrance -->
                    <div class="cave-area">
                        <div class="cave-rock"></div>
                        <div class="cave-opening"></div>
                    </div>

                    <!-- Ancient ruins -->
                    <div class="ancient-ruins">
                        <div class="ruin-pillar pillar-one"></div>
                        <div class="ruin-pillar pillar-two"></div>
                        <div class="ruin-pillar pillar-three"></div>
                        <div class="ruin-stone"></div>
                    </div>

                    <!-- Guardian -->
                    <div class="guardian" id="guardian">
                        <div class="guardian-head"></div>
                        <div class="guardian-body"></div>
                    </div>

                    <!-- Interaction message -->
                    <div class="game-message" id="gameMessage">
                        Welcome to the Verdant Forest.
                        Explore carefully, Guardian.
                    </div>

                </div>
            </div>

            <div class="game-hint">
                Explore the forest and discover its secrets.
            </div>

        </section>

        <aside class="game-sidebar">

            <div class="sidebar-card">
                <h2>Guardian Status</h2>
                <p>Name: <?php echo htmlspecialchars($guardianName); ?></p>
                <p>Chapter: The Awakening</p>
                <p>World: Verdant Forest</p>
            </div>

            <div class="sidebar-card">
                <h2>Soul Progress</h2>
                <div class="soul-count">
                    <span>Souls Restored</span>
                    <strong id="soulCount"><?php echo $souls; ?>/7</strong>
                </div>
                <p class="small-note">
                    Only one Soul can be restored in this chapter.
                </p>
            </div>

            <div class="sidebar-card">
                <h2>Current Mission</h2>
                <p id="missionText">
                    Explore the forest and find the hidden clues.
                </p>
            </div>

            <div class="sidebar-card">
                <h2>Controls</h2>
                <p>W / A / S / D - Move</p>
                <p>Arrow Keys - Move</p>
                <p>E - Interact</p>
            </div>

        </aside>

    </main>

    <!-- Mobile controls -->
    <div class="mobile-controls">

        <div class="direction-pad">
            <button type="button" data-direction="up">▲</button>

            <div>
                <button type="button" data-direction="left">◀</button>
                <button type="button" data-direction="down">▼</button>
                <button type="button" data-direction="right">▶</button>
            </div>
        </div>

        <button type="button" id="interactButton" class="interact-button">
            INTERACT
        </button>

    </div>

</div>

<script src="/soulseal/js/controls.js"></script>
<script src="/soulseal/js/adaptive-ai.js"></script>
<script src="/soulseal/js/progression.js"></script>
<script src="/soulseal/js/game.js"></script>

</body>
</html>
