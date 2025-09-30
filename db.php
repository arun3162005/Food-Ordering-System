<?php
$mysqli = new mysqli("localhost", "root", "","food_ordering");

if ($mysqli->connect_error) {
    die("Database connection failed: " . $mysqli->connect_error);
}
?>
