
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

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid data."]);
    exit;
}

$allowedClues = [
    "Ancient Tree",
    "Forgotten Stone",
    "Forest Ruins",
    "Hidden Shrine"
];

$allowedMissions = [
    "Explore the Verdant Forest",
    "Discover Ancient Clues",
    "Find Hidden Forest Paths",
    "Solve Ancient Puzzles",
    "Survive Forest Creatures",
    "Track the Forest Beast",
    "Restore the Lost Soul"
];

$clues = $data['discovered_clues'] ?? [];
$completed = $data['completed_missions'] ?? [];

if (!is_array($clues) || !is_array($completed)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid progress lists."]);
    exit;
}

$clues = array_values(array_unique(array_filter(
    $clues,
    fn($item) => is_string($item) && in_array($item, $allowedClues, true)
)));

$completed = array_values(array_unique(array_filter(
    $completed,
    fn($item) => is_string($item) && in_array($item, $allowedMissions, true)
)));

$day = filter_var($data['game_day'] ?? 1, FILTER_VALIDATE_INT);
$x = filter_var($data['guardian_x'] ?? 48, FILTER_VALIDATE_FLOAT);
$y = filter_var($data['guardian_y'] ?? 45, FILTER_VALIDATE_FLOAT);
$mission = $data['current_mission'] ?? $allowedMissions[0];

if ($day === false || $day < 1 || $day > 7 ||
    $x === false || $x < 0 || $x > 100 ||
    $y === false || $y < 0 || $y > 100 ||
    !is_string($mission) || !in_array($mission, $allowedMissions, true)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid progress values."]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "UPDATE player_progress
         SET discovered_clues = :clues,
             game_day = :day,
             current_mission = :mission,
             guardian_x = :x,
             guardian_y = :y,
             completed_missions = :completed,
             last_played = CURRENT_TIMESTAMP
         WHERE user_id = :user_id"
    );

    $stmt->execute([
        "clues" => json_encode($clues),
        "day" => $day,
        "mission" => $mission,
        "x" => $x,
        "y" => $y,
        "completed" => json_encode($completed),
        "user_id" => $_SESSION['user_id']
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Game progress saved."
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Could not save progress."
    ]);
}
?>
