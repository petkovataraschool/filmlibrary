<?php
require "auth.php";
require "vendor/autoload.php";
require "db.php";

$loader = new \Twig\Loader\FilesystemLoader("templates");
$twig = new \Twig\Environment($loader);

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $title = trim(filter_input(INPUT_POST, "title", FILTER_SANITIZE_SPECIAL_CHARS));
    $genre = trim(filter_input(INPUT_POST, "genre", FILTER_SANITIZE_SPECIAL_CHARS));
    $year = filter_input(INPUT_POST, "release_year", FILTER_VALIDATE_INT);
    $director = trim(filter_input(INPUT_POST, "director", FILTER_SANITIZE_SPECIAL_CHARS));
    $rating = filter_input(INPUT_POST, "rating", FILTER_VALIDATE_FLOAT);
    $description = trim(filter_input(INPUT_POST, "description", FILTER_SANITIZE_SPECIAL_CHARS));

    if (!$id || $title == "" || $genre == "" || $director == "") {
        $error = "Please fill in all the fields.";
    } elseif ($year === false || $year < 1888 || $year > 2030) {
        $error = "Please enter a valid year.";
    } elseif ($rating === false || $rating < 0 || $rating > 10) {
        $error = "Rating must be between 0 and 10.";
    } else {
        $stmt = $conn->prepare("UPDATE films SET title = ?, genre = ?, release_year = ?, director = ?, rating = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssisdsi", $title, $genre, $year, $director, $rating, $description, $id);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }

    $film = $_POST;
} else {
    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

    $stmt = $conn->prepare("SELECT * FROM films WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $film = $stmt->get_result()->fetch_assoc();

    if (!$film) {
        header("Location: index.php");
        exit;
    }
}

echo $twig->render("edit.html.twig", ["film" => $film, "error" => $error]);
?>