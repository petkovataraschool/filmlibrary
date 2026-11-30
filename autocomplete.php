<?php
require "db.php";

$term = trim(filter_input(INPUT_GET, "term", FILTER_SANITIZE_SPECIAL_CHARS) ?? "");

$titles = [];

if (strlen($term) >= 2) {
    $like = "%" . $term . "%";
    $stmt = $conn->prepare("SELECT id, title, release_year FROM films WHERE title LIKE ? ORDER BY title LIMIT 10");
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $titles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

header("Content-Type: application/json");
echo json_encode($titles);
?>