
<?php
require_once "../config/dbconnection.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        $error = "Invalid request. Please try again.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";

    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";

    } else {

        try {
            // Check whether email already exists
            $stmt = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $error = "This email is already registered.";

            } else {

                // Hash password
                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert new user
                $stmt = $conn->prepare(
                    "INSERT INTO users (email, password_hash)
                     VALUES (?, ?)"
                );

                $stmt->execute([$email, $password_hash]);

                $success = "Registration successful! You can now login.";
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <h2>Create Account</h2>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success">
            <?= htmlspecialchars($success) ?>
            <a href="login.php">Login here</a>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email"
               autocomplete="email"
               required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Enter password"
               minlength="8"
               autocomplete="new-password"
               required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password"
               placeholder="Confirm password"
               minlength="8"
               autocomplete="new-password"
               required>

        <button type="submit">Register</button>

    </form>

    <p class="link">
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>
