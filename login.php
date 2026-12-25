<?php
require_once "helpers.php";

if (is_admin()) {
    header("Location: internal.php");
    exit();
}

$error = "";
$username = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Both fields are required.";
    } else {
        require_once "db_config.php";
        $stmt = $pdo->prepare("SELECT AdminID, PasswordHash, AdminLevel FROM adminusers WHERE Username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["PasswordHash"])) {
            session_regenerate_id(true);
            $_SESSION["AdminID"] = $user["AdminID"];
            $_SESSION["AdminLevel"] = $user["AdminLevel"];
            $_SESSION["LastLogin"] = date("Y-m-d H:i");

            $update = $pdo->prepare("UPDATE adminusers SET LastLogin = NOW() WHERE AdminID = ?");
            $update->execute([$user["AdminID"]]);

            header("Location: internal.php");
            exit();
        }
        $error = "Invalid username or password.";
    }
}

$pageTitle = "Login";
include "header.php";
include "menu.php";
?>
<div id="content" class="clearfix">
    <aside></aside>
    <div class="main">
        <h1>Admin Login</h1>
<?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
<?php endif; ?>
        <form method="post" action="login.php">
            <table>
                <tr><td>Username:</td><td><input type="text" name="username" value="<?= e($username) ?>" required></td></tr>
                <tr><td>Password:</td><td><input type="password" name="password" required></td></tr>
                <tr><td colspan="2"><input type="submit" value="Login"></td></tr>
            </table>
        </form>
    </div>
</div>
<?php include "footer.php"; ?>
