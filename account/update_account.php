
<?php
require_once "../config/dbconnection.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Get current account
$stmt = $conn->prepare(
    "SELECT id, email, password_hash
     FROM users WHERE id = ?"
);

$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch();

if (!$user) {
    exit("Account not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    $email = trim($_POST["email"] ?? "");
    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Verify CSRF token
    if (!hash_equals($_SESSION["csrf_token"], $token)) {

        $error = "Invalid request. Please try again.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Enter a valid email address.";

    } elseif (!password_verify(
        $current_password,
        $user["password_hash"]
    )) {

        $error = "Your current password is incorrect.";

    } elseif (
        $new_password !== "" &&
        strlen($new_password) < 8
    ) {

        $error = "New password must be at least 8 characters.";

    } elseif (
        $new_password !== $confirm_password
    ) {

        $error = "New passwords do not match.";

    } else {

        try {

            if ($new_password !== "") {

                // Update email and password
                $new_hash = password_hash(
                    $new_password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "UPDATE users
                     SET email = ?, password_hash = ?
                     WHERE id = ?"
                );

                $stmt->execute([
                    $email,
                    $new_hash,
                    $_SESSION["user_id"]
                ]);

            } else {

                // Update email only
                $stmt = $conn->prepare(
                    "UPDATE users
                     SET email = ?
                     WHERE id = ?"
                );

                $stmt->execute([
                    $email,
                    $_SESSION["user_id"]
                ]);
            }

            // Update session email
            $_SESSION["user_email"] = $email;

            // Refresh displayed account
            $user["email"] = $email;

            $success = "Account updated successfully!";

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $error = "This email address is already registered.";
            } else {
                error_log($e->getMessage());
                $error = "Unable to update account.";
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
    <title>Update Account</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <h2>Update Account</h2>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label>Email Address</label>
        <input type="email"
               name="email"
               value="<?= htmlspecialchars($user["email"]) ?>"
               required>

        <label>Current Password</label>
        <input type="password"
               name="current_password"
               autocomplete="current-password"
               required>

        <label>New Password (Optional)</label>
        <input type="password"
               name="new_password"
               minlength="8"
               autocomplete="new-password">

        <label>Confirm New Password</label>
        <input type="password"
               name="confirm_password"
               minlength="8"
               autocomplete="new-password">

        <button type="submit">Update Account</button>

    </form>

    <p class="link">
        <a href="view_account.php">Back to Account</a>
    </p>

</div>

</body>
</html>
