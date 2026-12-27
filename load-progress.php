
<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Please login again."
    ]);
    exit;
}

require_once __DIR__ . "/config/database.php";

try {
    $stmt = $conn->prepare(
        "SELECT
            discovered_clues,
            game_day,
            current_mission,
            guardian_x,
            guardian_y,
            completed_missions
         FROM player_progress
         WHERE user_id = :user_id"
    );

    $stmt->execute([
        "user_id" => $_SESSION['user_id']
    ]);

    $progress = $stmt->fetch();

    if (!$progress) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Player progress not found."
        ]);
        exit;
    }

    $clues = json_decode($progress['discovered_clues'] ?? '[]', true);
    $completed = json_decode($progress['completed_missions'] ?? '[]', true);

    if (!is_array($clues)) {
        $clues = [];
    }

    if (!is_array($completed)) {
        $completed = [];
    }

    echo json_encode([
        "success" => true,
        "discovered_clues" => $clues,
        "game_day" => (int) $progress['game_day'],
        "current_mission" => $progress['current_mission'],
        "guardian_x" => (float) $progress['guardian_x'],
        "guardian_y" => (float) $progress['guardian_y'],
        "completed_missions" => $completed
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Could not load game progress."
    ]);
}
?>
