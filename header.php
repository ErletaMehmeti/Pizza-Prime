<?php 
// Lidhim databazën me header-in që të jetë në dispozicion kudo
require_once __DIR__ . '/../config/database.php'; 
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Prime</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Rruga absolute për CSS -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

    <div class="top-nav">
        <a href="/Pizza%20Prime/index.php" class="active">Ballina</a>
        <a href="#">Rreth Nesh</a>
        <a href="#">Kontakt</a>
    </div>

    <header class="main-nav">
        <div class="logo">
            <div class="logo-text">PIZZA PRIME</div>
        </div>
        
        <div class="nav-actions">
            <div class="city">📍 Prishtinë, Kosovë</div>
            <a href="/Pizza%20Prime/apliko.php" class="btn-outline">Apliko</a>
            <button class="btn-solid">Hyr</button>
            <div class="cart-icon">🛒</div>
        </div>
    </header>