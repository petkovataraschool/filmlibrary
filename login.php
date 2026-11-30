<?php
session_start();
require "vendor/autoload.php";
require "db.php";

$loader = new \Twig\Loader\FilesystemLoader("templates");
$twig = new \Twig\Environment($loader);

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim(filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS));
    $password = $_POST["password"] ?? "";
    $captcha = filter_input(INPUT_POST, "captcha", FILTER_VALIDATE_INT);

    if ($captcha === false || $captcha !== ($_SESSION["captcha_answer"] ?? null)) {
        $error = "Wrong captcha answer. Please try again.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            header("Location: index.php");
            exit;
        } else {
            $error = "Wrong username or password.";
        }
    }
}

$num1 = rand(1, 9);
$num2 = rand(1, 9);
$_SESSION["captcha_answer"] = $num1 + $num2;

echo $twig->render("login.html.twig", [
    "error" => $error,
    "num1" => $num1,
    "num2" => $num2
]);
?>