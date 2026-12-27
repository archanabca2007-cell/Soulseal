
<?php
session_start();

require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $error = "Invalid request. Please refresh the page and try again.";
    } elseif ($identity === "" || $password === "") {
        $error = "Please enter your Guardian Name or Email and Password.";
    } else {
        $sql = "SELECT * FROM users
                WHERE guardian_name = :guardian_name
                OR email = :email
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':guardian_name' => $identity,
            ':email' => $identity
        ]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['guardian_name'] = $user['guardian_name'];
            $_SESSION['email'] = $user['email'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Incorrect Guardian Name/Email or Password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SOULSEAL</title>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>

    <main class="login-container">

        <section class="brand-section">
            <div class="brand-content">
                <h1>SOULSEAL</h1>
                <h2>Rise of the Last Guardian</h2>
                <p>A Game of Sacrifice and Redemption</p>
                <div class="brand-line"></div>
                <p class="brand-description">
                    Enter the forest. Discover the truth.
                    Restore the lost Soul.
                </p>
            </div>
        </section>

        <section class="form-section">
            <div class="login-card">

                <h2>Welcome Back, Guardian</h2>
                <p class="subtitle">Continue your journey</p>

                <?php if ($error !== ""): ?>
                    <div class="error-message">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <label for="identity">Guardian Name or Email</label>
                    <input
                        type="text"
                        id="identity"
                        name="identity"
                        placeholder="Enter your Guardian Name or Email"
                        value="<?= htmlspecialchars($_POST['identity'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >

                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                    <button type="submit">ENTER THE WORLD</button>

                </form>

                <p class="register-link">
                    New Guardian?
                    <a href="register.php">Create an Account</a>
                </p>

                <a href="index.php" class="back-link">Back to Home</a>

            </div>
        </section>

    </main>

</body>
</html>
