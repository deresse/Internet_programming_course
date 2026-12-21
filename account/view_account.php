
<?php
require_once "../config/dbconnection.php";

// Check authentication
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Get logged-in user's information
$stmt = $conn->prepare(
    "SELECT id, email, created_at
     FROM users
     WHERE id = ?"
);

$stmt->execute([$_SESSION["user_id"]]);

$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    exit("Account not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Account</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>My Account Information</h2>

    <p>
        <strong>User ID:</strong>
        <?= htmlspecialchars((string)$user["id"]) ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?= htmlspecialchars($user["email"]) ?>
    </p>

    <p>
        <strong>Account Created:</strong>
        <?= htmlspecialchars($user["created_at"]) ?>
    </p>

    <a href="update_account.php">Update Account</a>

    <br><br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
