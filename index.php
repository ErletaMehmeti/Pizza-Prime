<?php
require_once "config.php";

// Marrim kategoritë
$stmtCat = $conn->query("SELECT * FROM categories");
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #fff; color: #333; overflow-x: hidden; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .animate-up { opacity: 0; animation: fadeUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }

    /* NAVBAR */
    .top-nav { display: flex; gap: 30px; padding: 15px 10%; font-size: 14px; border-bottom: 1px solid #eee; }
    .top-nav a { color: #666; text-decoration: none; transition: 0.3s; }
    .top-nav a:hover { color: #3cb54a; }
    .top-nav a.active { color: #3cb54a; font-weight: 600; }

    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; letter-spacing: -1px; }

    .nav-actions { display: flex; align-items: center; gap: 15px; font-size: 14px; }
    .nav-actions .city { display: flex; align-items: center; gap: 5px; color: #555; }
    .btn-outline { border: 1px solid #3cb54a; color: #3cb54a; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; background: transparent; cursor: pointer; transition: 0.3s; display: inline-block; }
    .btn-outline:hover { background: #3cb54a; color: white; }
    .btn-solid { background: #e8f5e9; color: #3cb54a; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; transition: 0.3s; display: inline-block;}
    .btn-solid:hover { background: #3cb54a; color: white; }
    .cart-icon { background: #005c3a; color: white; padding: 10px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.3s; }
    .cart-icon:hover { transform: scale(1.1); background: #004d30; }

    .category-nav { display: flex; gap: 25px; padding: 0 10% 20px; font-size: 15px; overflow-x: auto; white-space: nowrap; scrollbar-width: none;}
    .category-nav::-webkit-scrollbar { display: none; }
    .category-nav a { color: #555; text-decoration: none; padding-bottom: 5px; transition: 0.3s; }
    .category-nav a:hover { color: #000; font-weight: 600;}

    /* HERO BANNER */
    .hero-banner { 
        margin: 0 10% 40px; 
        border-radius: 20px; 
        overflow: hidden; 
        position: relative; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        height: 450px; 
        width: 80%;
    }
    .hero-banner img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
        object-position: center; 
        display: block; 
        transition: transform 0.5s ease;
    }
    .hero-banner:hover img { transform: scale(1.03); }

    /* MENU GRID */
    .section-title { font-size: 28px; color: #005c3a; margin: 0 10% 20px; font-weight: 700; }
    .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 30px; padding: 0 10% 60px; }
    
    .item { text-align: left; background: #fff; transition: all 0.3s ease; padding: 15px; border-radius: 10px; }
    .item:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
    
    .item-img-container { width: 100%; height: 180px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px; }
    .item-img-container img { max-width: 100%; max-height: 100%; object-fit: contain; filter: drop-shadow(0 10px 10px rgba(0,0,0,0.1)); transition: transform 0.3s ease;}
    .item:hover .item-img-container img { transform: scale(1.05); }
    
    .item h3 { font-size: 16px; font-weight: 600; color: #222; margin-bottom: 10px; line-height: 1.2; }
    .item-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; }
    .item-price { font-size: 15px; font-weight: 700; color: #111; }
    .btn-choose { background: #e8f5e9; color: #3cb54a; border: none; padding: 8px 20px; border-radius: 5px; font-weight: 600; cursor: pointer; transition: 0.3s; }
    .btn-choose:hover { background: #3cb54a; color: white; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .top-nav { display: none; }
        .main-nav { padding: 15px 5%; flex-wrap: wrap; gap: 15px; }
        .category-nav { padding: 0 5% 15px; gap: 15px; }
        .section-title, .menu-grid { margin: 0 5% 20px; padding: 0; }
        .hero-banner { margin: 0 5% 30px; height: 250px; width: 90%; }
        .menu-grid { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px;}
        .item-img-container { height: 120px; }
    }
</style>
</head>
<body>

    <div class="top-nav animate-up" style="animation-delay: 0.1s;">
        <a href="index.php" class="active">Ballina</a>
        <a href="rreth-nesh.php">Rreth Nesh</a>
        <a href="kontakt.php">Kontakt</a>
    </div>

    <header class="main-nav animate-up" style="animation-delay: 0.2s;">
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

    <nav class="category-nav animate-up" style="animation-delay: 0.3s;">
        <?php foreach ($categories as $cat): 
            $checkStmt = $conn->prepare("SELECT COUNT(*) FROM products WHERE category_id = :cid");
            $checkStmt->execute(['cid' => $cat['id']]);
            $hasProducts = $checkStmt->fetchColumn();
            
            if ($hasProducts > 0): ?>
                <a href="#cat-<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></a>
            <?php endif; 
        endforeach; ?>
    </nav>

    <!-- Hero Banner -->
    <div class="hero-banner animate-up" style="animation-delay: 0.4s;">
        <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1600&q=80" alt="Pizza Banner">
    </div>

    <!-- PRODUKTET (VETËM NJË BLLOK, NUK KA ASGJË TË SHKRUAR ME DORË POSHTË) -->
    <?php 
    $delay = 0.5; 
    foreach ($categories as $cat): 
        
        $stmtProd = $conn->prepare("SELECT * FROM products WHERE category_id = :cid");
        $stmtProd->execute(['cid' => $cat['id']]);
        $products = $stmtProd->fetchAll(PDO::FETCH_ASSOC);

        if (count($products) > 0): 
    ?>
        
        <h2 class="section-title animate-up" id="cat-<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></h2>
        
        <div class="menu-grid">
            <?php
            foreach ($products as $prod): 
                $foto = "http://127.0.0.1/Pizza%20Prime/images/" . $prod['image']; 
                $delay += 0.1; 
            ?>
            
            <div class="item animate-up" style="animation-delay: <?= $delay ?>s;">
                <div class="item-img-container">
                    <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" onerror="this.src='https://via.placeholder.com/200x150?text=Pa+Foto'">
                </div>
                <h3><?= htmlspecialchars($prod['name']) ?></h3>
                <div class="item-footer">
                    <span class="item-price">€<?= number_format((float)$prod['price'], 2) ?></span>
                    <button class="btn-choose" onclick="shtoNeShporte('<?= htmlspecialchars($prod['name']) ?>', <?= $prod['price'] ?>, '<?= htmlspecialchars($foto) ?>')">Choose</button>
                </div>
            </div>

            <?php endforeach; ?>
        </div>
    <?php 
        endif; 
    endforeach; 
    ?>

    <!-- SKRIPTI I SHPORTËS -->
    <script>
        function shtoNeShporte(emri, cmimi, fotoja) {
            let shporta = JSON.parse(localStorage.getItem('shporta')) || [];
            let ekziston = shporta.find(item => item.emri === emri);
            if (ekziston) {
                ekziston.sasia += 1;
            } else {
                shporta.push({ emri: emri, cmimi: cmimi, fotoja: fotoja, sasia: 1 });
            }
            localStorage.setItem('shporta', JSON.stringify(shporta));
            alert('✅ ' + emri + ' u shtua në shportë!');
        }
    </script>
</body>
</html>