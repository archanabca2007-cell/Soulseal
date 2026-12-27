
<?php
session_start();

require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$success = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $guardianName = trim($_POST['guardian_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $error = "Invalid request. Please refresh the page.";
    } elseif ($guardianName === "" || $email === "" || $password === "" || $confirmPassword === "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must contain at least 6 characters.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {

        $check = $conn->prepare(
            "SELECT id FROM users
             WHERE guardian_name = :guardian_name OR email = :email"
        );

        $check->execute([
            ':guardian_name' => $guardianName,
            ':email' => $email
        ]);

        if ($check->fetch()) {
            $error = "Guardian Name or Email already exists.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $conn->prepare(
                    "INSERT INTO users (guardian_name, email, password)
                     VALUES (:guardian_name, :email, :password)"
                );

                $stmt->execute([
                    ':guardian_name' => $guardianName,
                    ':email' => $email,
                    ':password' => $hashedPassword
                ]);

                $userId = $conn->lastInsertId();

                $progress = $conn->prepare(
                    "INSERT INTO player_progress (user_id)
                     VALUES (:user_id)"
                );

                $progress->execute([
                    ':user_id' => $userId
                ]);

                $success = "Account created successfully! You can now log in.";

            } catch (PDOException $e) {
                error_log("Registration failed: " . $e->getMessage());
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | SOULSEAL</title>
    <link rel="stylesheet" href="css/register.css">
</head>

<body>

    <main class="register-container">

        <section class="brand-section">
            <h1>SOULSEAL</h1>
            <h2>Become the Last Guardian</h2>
            <p>A Game of Sacrifice and Redemption</p>
            <div class="brand-line"></div>
            <p class="description">
                Every journey begins with a choice.
                Create your Guardian account and enter the forest.
            </p>
        </section>

        <section class="form-section">
            <div class="register-card">

                <h2>Create Your Account</h2>
                <p class="subtitle">Begin your journey as a Guardian</p>

                <?php if ($error !== ""): ?>
                    <div class="message error">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if ($success !== ""): ?>
                    <div class="message success">
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                        <br><br>
                        <a href="login.php">Go to Login</a>
                    </div>
                <?php endif; ?>

                <?php if ($success === ""): ?>

                    <form method="POST" action="register.php">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <label for="guardian_name">Guardian Name</label>
                        <input
                            type="text"
                            id="guardian_name"
                            name="guardian_name"
                            placeholder="Choose your Guardian Name"
                            maxlength="50"
                            value="<?= htmlspecialchars($_POST['guardian_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            maxlength="100"
                            value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a password (minimum 6 characters)"
                            required
                        >

                        <label for="confirm_password">Confirm Password</label>
                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Re-enter your password"
                            required
                        >

                        <button type="submit">CREATE ACCOUNT</button>

                    </form>

                <?php endif; ?>

                <p class="login-link">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

                <a href="index.php" class="back-link">Back to Home</a>

            </div>
        </section>

    </main>

</body>
</html>
