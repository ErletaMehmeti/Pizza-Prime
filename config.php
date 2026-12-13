<?php
$host = "localhost";
$dbname = "urbanpizza_db"; // Emri i databazës tënde
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Gabim ne lidhjen me databazen: " . $e->getMessage());
}
?>