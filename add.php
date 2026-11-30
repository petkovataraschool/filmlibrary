<?php
require "auth.php";
require "vendor/autoload.php";
require "db.php";

$loader = new \Twig\Loader\FilesystemLoader("templates");
$twig = new \Twig\Environment($loader);

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim(filter_input(INPUT_POST, "title", FILTER_SANITIZE_SPECIAL_CHARS));
    $genre = trim(filter_input(INPUT_POST, "genre", FILTER_SANITIZE_SPECIAL_CHARS));
    $year = filter_input(INPUT_POST, "release_year", FILTER_VALIDATE_INT);
    $director = trim(filter_input(INPUT_POST, "director", FILTER_SANITIZE_SPECIAL_CHARS));
    $rating = filter_input(INPUT_POST, "rating", FILTER_VALIDATE_FLOAT);
    $description = trim(filter_input(INPUT_POST, "description", FILTER_SANITIZE_SPECIAL_CHARS));

    if ($title == "" || $genre == "" || $director == "") {
        $error = "Please fill in all the fields.";
    } elseif ($year === false || $year < 1888 || $year > 2030) {
        $error = "Please enter a valid year.";
    } elseif ($rating === false || $rating < 0 || $rating > 10) {
        $error = "Rating must be between 0 and 10.";
    } else {
        $stmt = $conn->prepare("INSERT INTO films (title, genre, release_year, director, rating, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisds", $title, $genre, $year, $director, $rating, $description);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }
}

echo $twig->render("add.html.twig", ["error" => $error]);
?>