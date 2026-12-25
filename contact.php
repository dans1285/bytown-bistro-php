<?php
require_once "helpers.php";

$fields = [
    "customerfName" => "First name",
    "customerlName" => "Last name",
    "phoneNumber" => "Phone number",
    "emailAddress" => "Email address",
    "username" => "Username",
    "referral" => "How you heard about us",
];
$referrals = ["newspaper" => "Newspaper", "radio" => "Radio", "tv" => "Television", "other" => "Other"];

$values = array_fill_keys(array_keys($fields), "");
$errors = [];
$saved = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($fields as $name => $label) {
        $values[$name] = trim($_POST[$name] ?? "");
        if ($values[$name] === "") {
            $errors[] = "$label is required.";
        }
    }
    if ($values["emailAddress"] !== "" && !filter_var($values["emailAddress"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email address is not valid.";
    }
    if ($values["phoneNumber"] !== "" && !preg_match('/^[0-9 ()+\-.]{7,20}$/', $values["phoneNumber"])) {
        $errors[] = "Phone number is not valid.";
    }
    if ($values["referral"] !== "" && !isset($referrals[$values["referral"]])) {
        $errors[] = "Please pick how you heard about us.";
    }

    if (!$errors) {
        require_once "db_config.php";
        try {
            $stmt = $pdo->prepare("INSERT INTO mailingList (firstName, lastName, phoneNumber, emailAddress, userName, referrer)
                                   VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $values["customerfName"],
                $values["customerlName"],
                $values["phoneNumber"],
                $values["emailAddress"],
                $values["username"],
                $values["referral"],
            ]);
            $saved = true;
            $values = array_fill_keys(array_keys($fields), "");
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $errors[] = "That email address or username is already on the list.";
            } else {
                error_log("Newsletter signup failed: " . $e->getMessage());
                $errors[] = "Sorry, we could not save your information. Please try again later.";
            }
        }
    }
}

$pageTitle = "Contact";
include "header.php";
include "menu.php";
?>
<div id="content" class="clearfix">
    <aside>
        <h2>Mailing Address</h2>
        <h3>214 Elgin St<br>Ottawa, ON K2P 1L7</h3>
        <h2>Phone Number</h2>
        <h3>(613) 555-0142</h3>
        <h2>Email Address</h2>
        <h3>info@bytownbistro.example</h3>
    </aside>
    <div class="main">
        <h1>Sign up for our newsletter</h1>
<?php if ($saved): ?>
        <p class="success">Thank you! You have been added to our mailing list.</p>
<?php endif; ?>
<?php if ($errors): ?>
        <ul class="errors">
<?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
        <p>Please fill out the form to get updates!</p>
        <form name="frmNewsletter" id="frmNewsletter" method="post" action="contact.php">
            <table>
                <tr><td>First Name:</td><td><input type="text" name="customerfName" size="40" maxlength="50" value="<?= e($values["customerfName"]) ?>" required></td></tr>
                <tr><td>Last Name:</td><td><input type="text" name="customerlName" size="40" maxlength="50" value="<?= e($values["customerlName"]) ?>" required></td></tr>
                <tr><td>Phone Number:</td><td><input type="tel" name="phoneNumber" size="40" maxlength="20" value="<?= e($values["phoneNumber"]) ?>" required></td></tr>
                <tr><td>Email Address:</td><td><input type="email" name="emailAddress" size="40" maxlength="100" value="<?= e($values["emailAddress"]) ?>" required></td></tr>
                <tr><td>Username:</td><td><input type="text" name="username" size="20" maxlength="30" value="<?= e($values["username"]) ?>" required></td></tr>
                <tr><td>How did you hear<br> about us?</td>
                    <td><select name="referral" required>
                        <option value="">Select referrer</option>
<?php foreach ($referrals as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $values["referral"] === $value ? " selected" : "" ?>><?= e($label) ?></option>
<?php endforeach; ?>
                    </select></td></tr>
                <tr><td colspan="2"><input type="submit" value="Sign up!">&nbsp;&nbsp;<input type="reset" value="Reset Form"></td></tr>
            </table>
        </form>
    </div>
</div>
<?php include "footer.php"; ?>
