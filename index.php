<?php
require "init.php";

$sql = "SELECT * FROM films ORDER BY title";
$result = $conn->query($sql);
$films = $result->fetch_all(MYSQLI_ASSOC);

echo $twig->render("index.html.twig", ["films" => $films]);
?>