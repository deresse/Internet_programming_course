<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");

    exit();

}

?>
<h2>Welcome to Your Dashboard!</h2>

<p>
    Welcome,
    <?php echo htmlspecialchars($_SESSION["user_email"]); ?>
</p>

<hr>

<h3>Account Management</h3>

<p>
    <a href="view_account.php">
        View My Account
    </a>
</p>

<p>
    <a href="update_account.php">
        Update My Account
    </a>
</p>

<p>
    <a href="delete_account.php">
        Delete My Account
    </a>
</p>

<hr>

<form action="logout.php" method="POST">

    <input type="hidden"
           name="csrf_token"
           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

    <button type="submit">Logout</button>

</form>
