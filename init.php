<?php
header_remove("X-Powered-By");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://cdn.jsdelivr.net; script-src 'self' 'unsafe-inline'; frame-ancestors 'none'");

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "httponly" => true,
        "samesite" => "Strict"
    ]);
    session_start();
}

require_once "vendor/autoload.php";
require_once "db.php";

$loader = new \Twig\Loader\FilesystemLoader("templates");
$twig = new \Twig\Environment($loader);

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function check_csrf() {
    $sent = $_POST["csrf_token"] ?? "";
    if (!hash_equals($_SESSION["csrf_token"], $sent)) {
        die("Invalid request.");
    }
}

$twig->addGlobal("csrf_token", $_SESSION["csrf_token"]);
$twig->addGlobal("username", $_SESSION["username"] ?? null);
?>