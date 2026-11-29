<?php
require "vendor/autoload.php";
require "db.php";

$loader = new \Twig\Loader\FilesystemLoader("templates");
$twig = new \Twig\Environment($loader);

$sql = "SELECT * FROM films ORDER BY title";
$result = $conn->query($sql);
$films = $result->fetch_all(MYSQLI_ASSOC);

echo $twig->render("index.html.twig", ["films" => $films]);
?>