<?php
require_once "helpers.php";
require_admin();

$pageTitle = "Admin";
include "header.php";
include "menu.php";
?>
<div id="content" class="clearfix">
    <aside></aside>
    <div class="main">
        <h1>Admin Panel</h1>
        <p>Welcome back!</p>
        <p><strong>Admin ID:</strong> <?= e($_SESSION["AdminID"]) ?></p>
        <p><strong>Admin Level:</strong> <?= e($_SESSION["AdminLevel"]) ?></p>
        <p><strong>Signed in:</strong> <?= e($_SESSION["LastLogin"]) ?></p>
        <p><a href="mailing_list.php">View mailing list</a> | <a href="logout.php">Log out</a></p>
    </div>
</div>
<?php include "footer.php"; ?>
