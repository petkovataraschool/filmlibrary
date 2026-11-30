<?php
require "init.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        check_csrf();
    $username = trim(filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS));
    $password = $_POST["password"] ?? "";

    if (!preg_match("/^[a-zA-Z0-9_]{3,50}$/", $username)) {
        $error = "Username must be 3-50 letters, numbers or underscores.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $error = "That username is already taken.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hash);
            $stmt->execute();

            header("Location: login.php");
            exit;
        }
    }
}

echo $twig->render("register.html.twig", ["error" => $error]);
?>