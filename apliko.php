=<?php
require_once "config.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emri = trim($_POST["emri"] ?? ""); $email = trim($_POST["email"] ?? "");
    $telefoni = trim($_POST["telefoni"] ?? ""); $pozita = trim($_POST["pozita"] ?? "");
    $qyteti = trim($_POST["qyteti"] ?? ""); $mesazhi = trim($_POST["mesazhi"] ?? "");
    if (empty($emri) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($telefoni) || empty($pozita) || empty($qyteti)) {
        echo "<script>alert('Plotësoni të gjitha fushat!'); window.history.back();</script>"; exit;
    }
    try {
        $stmt = $conn->prepare("INSERT INTO aplikimet (emri, email, telefoni, pozita, qyteti, mesazhi) VALUES (:emri, :email, :telefoni, :pozita, :qyteti, :mesazhi)");
        $stmt->execute([":emri"=>$emri, ":email"=>$email, ":telefoni"=>$telefoni, ":pozita"=>$pozita, ":qyteti"=>$qyteti, ":mesazhi"=>$mesazhi]);
        echo "<script>alert('✅ Aplikimi u dërgua'); window.location.href='index.php';</script>";
    } catch (PDOException $e) { echo "Gabim: " . $e->getMessage(); }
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
    
    /* SFONDI I RI: E kuqe e hapur / rozë e butë */
    body { background: #fff8f8; color: #333; overflow-x: hidden; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-up {
        opacity: 0;
        animation: fadeUp 0.6s ease-out forwards;
    }

    /* NAVBAR */
    .top-nav { display: flex; gap: 30px; padding: 15px 10%; font-size: 14px; border-bottom: 1px solid #f5c6cb; }
    .top-nav a { color: #6c757d; text-decoration: none; transition: 0.3s; }
    .top-nav a:hover { color: #c90000; }

    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; background: #fce4e4; box-shadow: 0 2px 10px rgba(201, 0, 0, 0.05); }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; }
    .btn-outline { border: 1px solid #c90000; color: #c90000; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; transition: 0.3s;}
    .btn-outline:hover { background: #c90000; color: white; }

    /* HERO SECTION - ME OVERLAY TË ZBUTUR */
    .hero-apply {
        background: linear-gradient(rgba(120, 0, 0, 0.35), rgba(0, 0, 0, 0.5)), 
        url('https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1920&q=80') center/cover;
        color: white; text-align: center; padding: 80px 20px;
    }
    .hero-apply h1 { font-size: 42px; font-weight: 800; margin-bottom: 15px; letter-spacing: 1px;}
    .hero-apply p { font-size: 18px; max-width: 600px; margin: auto; opacity: 0.9; line-height: 1.6;}

    /* FORMAT */
    .form-wrapper { max-width: 800px; margin: -40px auto 60px; padding: 0 20px; position: relative; z-index: 10; }
    .form-container { 
        background: #ffffff; padding: 40px 50px; border-radius: 15px; 
        box-shadow: 0 15px 40px rgba(201, 0, 0, 0.08); 
        border-top: 5px solid #c90000; 
        border-left: 1px solid #f5c6cb;
        border-right: 1px solid #f5c6cb;
        border-bottom: 1px solid #f5c6cb;
    }
    /* TITULLI ME TË KUQE TË ERRËT */
    .form-container h2 { text-align: center; margin-bottom: 30px; color: #c90000; font-size: 28px;}
    
    .form-row { display: flex; gap: 20px; }
    .form-row .form-group { flex: 1; }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #495057; }
    .form-group input, .form-group select, .form-group textarea { 
        width: 100%; padding: 14px; border: 1px solid #f5c6cb; border-radius: 8px; 
        font-family: inherit; font-size: 15px; background: #fffafa; transition: 0.3s;
    }
    /* Efekti kur klikon brenda fushës */
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus { 
        outline: none; border-color: #c90000; background: #fff; 
        box-shadow: 0 0 0 3px rgba(201, 0, 0, 0.1);
    }
    
    /* BUTONI I KUQ */
    .submit-btn { 
        width: 100%; padding: 16px; background: #c90000; color: white; border: none; 
        border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px;
    }
    .submit-btn:hover { background: #a00000; box-shadow: 0 5px 15px rgba(201, 0, 0, 0.3); }

    @media (max-width: 768px) {
        .hero-apply { padding: 60px 20px; }
        .hero-apply h1 { font-size: 32px; }
        .form-container { padding: 30px 20px; }
        .form-row { flex-direction: column; gap: 0; } 
    }
</style>
</head>
<body>

    <div class="top-nav">
        <a href="index.php">Ballina</a>
        <a href="rreth-nesh.php">Rreth Nesh</a>
        <a href="kontakt.php">Kontakt</a>
    </div>

    <header class="main-nav">
        <div class="logo"><div class="logo-text">PIZZA PRIME</div></div>
        <div class="nav-actions"><a href="index.php" class="btn-outline">Kthehu në Ballinë</a></div>
    </header>

    <section class="hero-apply">
        <h1 class="animate-up" style="animation-delay: 0.1s;">Bëhu Pjesë e Ekipit</h1>
        <p class="animate-up" style="animation-delay: 0.2s;">Kërkojmë njerëz të pasionuar pas gastronomisë dhe shërbimit të shkëlqyer. Plotëso formularin dhe ne do të kontaktojmë me ty!</p>
    </section>

    <div class="form-wrapper animate-up" style="animation-delay: 0.3s;">
        <div class="form-container">
            <h2>Apliko për Punë</h2>
            <form action="apliko.php" method="POST">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Emri dhe Mbiemri</label>
                        <input type="text" name="emri" placeholder="Shkruaj emrin tënd" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Shkruaj email-in tënd" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Numri i Telefonit</label>
                        <input type="tel" name="telefoni" placeholder="+383 44 123 456" required>
                    </div>
                    <div class="form-group">
                        <label>Pozita që dëshiron</label>
                        <select name="pozita" required>
                            <option value="">Zgjedh pozitën</option>
                            <option>Kuzhinier</option>
                            <option>Kamarier</option>
                            <option>Delivery</option>
                            <option>Menaxher</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Qyteti</label>
                        <select name="qyteti" required>
                            <option value="">Zgjidh qytetin</option>
                            <option>Prishtinë</option>
                            <option>Prizren</option>
                            <option>Ferizaj</option>
                            <option>Tiranë</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Përvoja (Opsionale)</label>
                        <input type="text" placeholder="P.sh. 2 vite si kamarier">
                    </div>
                </div>

                <div class="form-group">
                    <label>Mesazh shtesë (Opsional)</label>
                    <textarea name="mesazhi" rows="3" placeholder="Na trego pak më shumë për veten tënde"></textarea>
                </div>

                <button type="submit" class="submit-btn">Dërgo Aplikimin</button>
            </form>
        </div>
    </div>

</body>
</html>