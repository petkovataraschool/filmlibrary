<?php
require_once "init.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>