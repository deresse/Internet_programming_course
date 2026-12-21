
<?php
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {

        $error = "Invalid request. Please try again.";

    } elseif ($confirmation !== "DELETE") {

        $error = "Please type DELETE to confirm.";

    } else {

        // Retrieve account password hash
        $stmt = $conn->prepare(
            "SELECT password_hash
             FROM users
             WHERE id = ?"
        );

        $stmt->execute([$_SESSION["user_id"]]);

        $user = $stmt->fetch();

        if (!$user || !password_verify(
            $password,
            $user["password_hash"]
        )) {

            $error = "Incorrect password.";

        } else {

            // Delete account
            $stmt = $conn->prepare(
                "DELETE FROM users WHERE id = ?"
            );

            $stmt->execute([$_SESSION["user_id"]]);

            // Destroy session
            $_SESSION = [];

            if (ini_get("session.use_cookies")) {

                $params = session_get_cookie_params();

                setcookie(
                    session_name(),
                    "",
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }

            session_destroy();

            header("Location: register.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <h2>Delete Account</h2>

    <div class="error">
        Warning: This action permanently deletes your account.
    </div>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label>Current Password</label>
        <input type="password"
               name="password"
               autocomplete="current-password"
               required>

        <label>Type DELETE to confirm</label>
        <input type="text"
               name="confirmation"
               placeholder="Type DELETE"
               required>

        <button type="submit">
            Permanently Delete Account
        </button>

    </form>

    <p class="link">
        <a href="view_account.php">Cancel and Go Back</a>
    </p>

</div>

</body>
</html>
