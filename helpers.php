<?php
date_default_timezone_set("America/Toronto");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function is_admin() {
    return isset($_SESSION["AdminID"]);
}

function require_admin() {
    if (!is_admin()) {
        header("Location: login.php");
        exit();
    }
}
