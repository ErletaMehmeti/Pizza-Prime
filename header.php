<?php 
require_once __DIR__ . '/../config/database.php'; 
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Prime</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="top-nav">
        <a href="index.php" class="active">Ballina</a>
        <a href="rreth-nesh.php">Rreth Nesh</a>
        <a href="kontakt.php">Kontakt</a>
    </div>

    <header class="main-nav">
        <div class="logo">
            <div class="logo-text">PIZZA PRIME</div>
        </div>
        
        <div class="nav-actions">
            <div class="city">📍 Prishtinë, Kosovë</div>
            <a href="apliko.php" class="btn-outline">Apliko</a>
            <a href="hyr.php" class="btn-solid">Hyr</a>
            <a href="shporta.php" class="cart-icon">🛒</a>
        </div>
    </header>