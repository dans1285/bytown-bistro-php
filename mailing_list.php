<?php
require_once "helpers.php";
require_admin();
require_once "db_config.php";

$rows = $pdo->query("SELECT firstName, lastName, emailAddress, phoneNumber, referrer
                     FROM mailingList ORDER BY lastName, firstName")->fetchAll();

$pageTitle = "Mailing List";
include "header.php";
include "menu.php";
?>
<div id="content" class="clearfix">
    <aside></aside>
    <div class="main">
        <h1>Mailing List</h1>
        <p><?= count($rows) ?> subscriber(s)</p>
        <table class="list">
            <tr><th>Full Name</th><th>Email Address</th><th>Phone</th><th>Heard From</th></tr>
<?php foreach ($rows as $row): ?>
            <tr>
                <td><?= e($row["firstName"] . " " . $row["lastName"]) ?></td>
                <td><?= e($row["emailAddress"]) ?></td>
                <td><?= e($row["phoneNumber"]) ?></td>
                <td><?= e($row["referrer"]) ?></td>
            </tr>
<?php endforeach; ?>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
