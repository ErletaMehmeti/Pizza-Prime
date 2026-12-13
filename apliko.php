<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emri = trim($_POST["emri"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telefoni = trim($_POST["telefoni"] ?? "");
    $pozita = trim($_POST["pozita"] ?? "");
    $qyteti = trim($_POST["qyteti"] ?? "");
    $mesazhi = trim($_POST["mesazhi"] ?? "");

    if (empty($emri) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($telefoni) || empty($pozita) || empty($qyteti)) {
        echo "<script>alert('Ju lutem plotesoni te gjitha fushat e detyrueshme!'); window.history.back();</script>";
        exit;
    }

    try {
        $sql = "INSERT INTO aplikimet (emri, email, telefoni, pozita, qyteti, mesazhi) 
                VALUES (:emri, :email, :telefoni, :pozita, :qyteti, :mesazhi)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ":emri" => $emri, ":email" => $email, ":telefoni" => $telefoni,
            ":pozita" => $pozita, ":qyteti" => $qyteti, ":mesazhi" => $mesazhi
        ]);
        echo "<script>alert('✅ Aplikimi u dërgua me sukses!'); window.location.href='index.php';</script>";
    } catch (PDOException $e) {
        echo "Gabim: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apliko për Punë - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #fff; color: #333; overflow-x: hidden; }
    .top-nav { display: flex; gap: 30px; padding: 15px 10%; font-size: 14px; border-bottom: 1px solid #eee; }
    .top-nav a { color: #666; text-decoration: none; }
    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; letter-spacing: -1px; }
    .btn-outline { border: 1px solid #3cb54a; color: #3cb54a; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; background: transparent; cursor: pointer; transition: 0.3s; }
    .btn-outline:hover { background: #3cb54a; color: white; }
    
    .form-container { max-width: 600px; margin: 50px auto; padding: 40px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .form-container h2 { text-align: center; margin-bottom: 20px; color: #005c3a; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;}
    .form-group input, .form-group select { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; }
    .submit-btn { width: 100%; padding: 14px; background: #3cb54a; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
    .submit-btn:hover { background: #2e9a3a; }
</style>
</head>
<body>

    <div class="top-nav">
        <a href="index.php">Ballina</a>
        <a href="#">Rreth Nesh</a>
        <a href="#">Kontakt</a>
    </div>

    <header class="main-nav">
        <div class="logo">
            <div class="logo-text">PIZZA PRIME</div>
        </div>
        <div class="nav-actions">
            <a href="index.php" class="btn-outline">Kthehu</a>
        </div>
    </header>

    <div class="form-container">
        <h2>Apliko për Punë</h2>
        <form action="apliko.php" method="POST">
            <div class="form-group"><label>Emri dhe Mbiemri</label><input type="text" name="emri" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Telefoni</label><input type="tel" name="telefoni" required></div>
            <div class="form-group">
                <label>Pozita</label>
                <select name="pozita" required>
                    <option value="">Zgjedh pozitën</option><option>Kuzhinier</option><option>Kamarier</option><option>Delivery</option>
                </select>
            </div>
            <div class="form-group">
                <label>Qyteti</label>
                <select name="qyteti" required>
                    <option value="">Zgjidh qytetin</option><option>Prishtinë</option><option>Prizren</option><option>Tiranë</option>
                </select>
            </div>
            <div class="form-group"><label>Mesazh</label><input type="text" name="mesazhi"></div>
            <button type="submit" class="submit-btn">Dërgo Aplikimin</button>
        </form>
    </div>

</body>
</html>