
<?php
require_once "../config/dbconnection.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        $error = "Invalid request. Please try again.";

    } else {

        try {

            // Find user by email
            $stmt = $conn->prepare(
                "SELECT id, email, password_hash
                 FROM users
                 WHERE email = ?"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch();

            // Verify password
            if ($user && password_verify(
                $password,
                $user["password_hash"]
            )) {

                // Prevent session fixation
                session_regenerate_id(true);

                // Store user information in session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_email"] = $user["email"];

                // Redirect to dashboard
                header("Location: dashboard.php");
                // Terminate script after redirect
                exit();

            } else {

                $error = "Invalid email or password.";

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = "Login failed. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <h2>User Login</h2>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

       <div> <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email"
               autocomplete="email"
               required>
</div>
<div>
        <label>Password</label>
        <input type="password" name="password"
               placeholder="Enter password"
               autocomplete="current-password"
               required>
</div>
<div>
        <button type="submit">Login</button>
</div>
    </form>

    <p class="link">
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</div>

</body>
</html>
