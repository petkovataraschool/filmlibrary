<?php
require "vendor/autoload.php";
require "db.php";

$loader = new \Twig\Loader\FilesystemLoader("templates");
$twig = new \Twig\Environment($loader);

$genre = trim(filter_input(INPUT_GET, "genre", FILTER_SANITIZE_SPECIAL_CHARS) ?? "");
$year = filter_input(INPUT_GET, "year", FILTER_VALIDATE_INT);
$min_rating = filter_input(INPUT_GET, "min_rating", FILTER_VALIDATE_FLOAT);

$conditions = [];
$params = [];
$types = "";

if ($genre != "") {
    $conditions[] = "genre = ?";
    $params[] = $genre;
    $types .= "s";
}
if ($year) {
    $conditions[] = "release_year = ?";
    $params[] = $year;
    $types .= "i";
}
if ($min_rating !== null && $min_rating !== false) {
    $conditions[] = "rating >= ?";
    $params[] = $min_rating;
    $types .= "d";
}

$sql = "SELECT * FROM films";
if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY title";

$stmt = $conn->prepare($sql);
if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$films = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$genreResult = $conn->query("SELECT DISTINCT genre FROM films ORDER BY genre");
$genres = array_column($genreResult->fetch_all(MYSQLI_ASSOC), "genre");

echo $twig->render("search.html.twig", [
    "films" => $films,
    "genres" => $genres,
    "genre" => $genre,
    "year" => $year,
    "min_rating" => $min_rating
]);
?>