<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rreth Nesh - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    
    /* SFONDI I RI: E kuqe e hapur / rozë e butë si ballina */
    body { background: #fff8f8; color: #333; overflow-x: hidden; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-up {
        opacity: 0;
        animation: fadeUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }

    .top-nav { display: flex; gap: 30px; padding: 15px 10%; font-size: 14px; border-bottom: 1px solid #f5c6cb; }
    .top-nav a { color: #6c757d; text-decoration: none; transition: 0.3s; }
    .top-nav a:hover { color: #c90000; }
    .top-nav a.active { color: #c90000; font-weight: 600; }

    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; background: #fce4e4; box-shadow: 0 2px 10px rgba(201, 0, 0, 0.05); }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; }
    .btn-outline { border: 1px solid #c90000; color: #c90000; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; transition: 0.3s;}
    .btn-outline:hover { background: #c90000; color: white; }

    /* HERO SECTION ME OVERLAY TË ZBUTUR DHE TEKST TË KUQ */
    .hero-about { 
        background: linear-gradient(rgba(120, 0, 0, 0.30), rgba(0, 0, 0, 0.45)), 
                    url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1920&q=80') center/cover; 
        color: white; text-align: center; padding: 120px 20px; 
    }
    .hero-about h1 { 
        font-size: 48px; font-weight: 800; margin-bottom: 15px; letter-spacing: 1px;
        color: #ff4d4d; /* E kuqe e ndritshme që bie në sy mbi foton e errët */
        text-shadow: 0 2px 10px rgba(0,0,0,0.7);
    }
    .hero-about p { 
        font-size: 18px; max-width: 700px; margin: auto; line-height: 1.6;
        color: #ffd6d6; /* Rozë e lehtë për tekstin */
        text-shadow: 0 1px 5px rgba(0,0,0,0.6);
    }

    .content-section { padding: 80px 10%; display: flex; gap: 60px; align-items: center; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; }
    .text-content { flex: 1; min-width: 300px; }
    
    /* TITUJT ME TË KUQE TË ERRËT */
    .text-content h2 { font-size: 36px; color: #c90000; margin-bottom: 20px; }
    .text-content p { font-size: 17px; line-height: 1.8; color: #495057; margin-bottom: 20px; }
    .image-content { flex: 1; min-width: 300px; position: relative; }

    .image-content img { 
        width: 100%; border-radius: 20px; box-shadow: 0 20px 40px rgba(201, 0, 0, 0.15); 
        display: block; transition: transform 0.5s ease; 
    }
    .image-content:hover img { transform: scale(1.02) rotate(1deg); }
  
    .image-badge {
        position: absolute; bottom: -20px; left: -20px;
        background: #c90000; color: white; padding: 20px 30px; 
        border-radius: 15px; box-shadow: 0 10px 20px rgba(201, 0, 0, 0.4);
        font-weight: 800; font-size: 24px; text-align: center; line-height: 1.2;
        animation: float 3s ease-in-out infinite;
    }
    .image-badge span { display: block; font-size: 14px; font-weight: 400; opacity: 0.9; }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    /* STATISTIKAT */
    .stats-section { background: #ffffff; padding: 60px 10%; display: flex; justify-content: space-around; flex-wrap: wrap; gap: 30px; text-align: center; border-top: 1px solid #f5c6cb; border-bottom: 1px solid #f5c6cb;}
    .stat-item h3 { font-size: 42px; color: #c90000; font-weight: 800; margin-bottom: 5px; transition: 0.3s; }
    .stat-item:hover h3 { transform: scale(1.1); color: #a00000;}
    .stat-item p { font-size: 16px; color: #495057; font-weight: 600; }

    /* VLERAT (Features) */
    .features { padding: 80px 10%; text-align: center; max-width: 1200px; margin: 0 auto;}
    .features h2 { font-size: 36px; color: #c90000; margin-bottom: 50px; }
    .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
    
    .feature-box { 
        background: #ffffff; padding: 40px 30px; border-radius: 15px; 
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); 
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        border-bottom: 4px solid transparent;
        border: 1px solid #f5c6cb;
    }
    
    .feature-box:hover { 
        transform: translateY(-10px); 
        box-shadow: 0 15px 30px rgba(201, 0, 0, 0.1); 
        border-bottom-color: #c90000; 
        border-color: #c90000;
    }
    
    .feature-box .icon { 
        font-size: 45px; margin-bottom: 20px; display: inline-block; 
        background: #fff5f5; width: 80px; height: 80px; line-height: 80px; 
        border-radius: 50%; transition: 0.3s;
    }
    .feature-box:hover .icon { background: #c90000; transform: rotate(10deg) scale(1.1); }
    
    .feature-box h3 { font-size: 22px; margin-bottom: 15px; color: #212529; }
    .feature-box p { color: #6c757d; font-size: 15px; line-height: 1.6;}

    @media (max-width: 768px) {
        .hero-about h1 { font-size: 32px; }
        .content-section { padding: 50px 5%; gap: 30px; }
        .image-badge { bottom: -15px; left: 10px; padding: 15px 20px; font-size: 18px;}
        .stat-item h3 { font-size: 32px; }
    }
</style>
</head>
<body>

    <div class="top-nav">
        <a href="index.php">Ballina</a>
        <a href="rreth-nesh.php" class="active">Rreth Nesh</a>
        <a href="kontakt.php">Kontakt</a>
    </div>

    <header class="main-nav">
        <div class="logo"><div class="logo-text">PIZZA PRIME</div></div>
        <div class="nav-actions"><a href="index.php" class="btn-outline">Kthehu në Ballinë</a></div>
    </header>

    <section class="hero-about">
        <h1 class="animate-up" style="animation-delay: 0.1s;">Historia Jonë</h1>
        <p class="animate-up" style="animation-delay: 0.2s;">Nga një pasion i vogël për gatimin, te piceria më e dashur në qytet. Zbulo pse Pizza Prime është zgjedhja e parë për ata që kërkojnë shije të vërtetë.</p>
    </section>

    <section class="content-section">
        <div class="text-content animate-up" style="animation-delay: 0.3s;">
            <h2>Pasioni për Pizza</h2>
            <p>Pizza Prime lindi nga një ëndërr e thjeshtë: të krijojmë një vend ku njerëzit mblidhen për të shijuar ushqimin më të mirë, të bërë me dashuri dhe përbërës të freskët.</p>
            <p>Çdo brumë që përgatisim kalon nëpër një proces fermentimi 48-orësh, duke i dhënë picës një strukturë unike dhe shije të paharrueshme. Furra jonë me dru dhe përbërësit e importuar direkt nga Italia janë sekreti i suksesit tonë.</p>
            <a href="index.php" class="btn-outline" style="display:inline-block; margin-top: 10px;">Shiko Menunë</a>
        </div>
        <div class="image-content animate-up" style="animation-delay: 0.4s;">
            <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=800&q=80" alt="Pizza Chef">
            <div class="image-badge">10+ <span>Vite Përvojë</span></div>
        </div>
    </section>

    <section class="stats-section">
        <div class="stat-item animate-up" style="animation-delay: 0.5s;">
            <h3>50K+</h3>
            <p>Klientë të Kënaqur</p>
        </div>
        <div class="stat-item animate-up" style="animation-delay: 0.6s;">
            <h3>30+</h3>
            <p>Lloje Picash</p>
        </div>
        <div class="stat-item animate-up" style="animation-delay: 0.7s;">
            <h3>15</h3>
            <p>Kuzhinierë Ekspertë</p>
        </div>
        <div class="stat-item animate-up" style="animation-delay: 0.8s;">
            <h3>100%</h3>
            <p>Përbërës Natyralë</p>
        </div>
    </section>

    <section class="features">
        <h2 class="animate-up">Pse të Zgjedhësh Pizza Prime?</h2>
        <div class="features-grid">
            
            <div class="feature-box animate-up" style="animation-delay: 0.2s;">
                <div class="icon">🍕</div>
                <h3>Përbërës të Freskët</h3>
                <p>Përdorim vetëm domate San Marzano, mozzarella të vërtetë dhe borzilok të freskët, të zgjedhur me kujdes çdo mëngjes.</p>
            </div>

            <div class="feature-box animate-up" style="animation-delay: 0.3s;">
                <div class="icon">🔥</div>
                <h3>Pjekje me Dru</h3>
                <p>Furra tradicionale italiane i jep picës atë koren e krokante dhe aromën e mrekullueshme që nuk e harron kurrë.</p>
            </div>

            <div class="feature-box animate-up" style="animation-delay: 0.4s;">
                <div class="icon">🚀</div>
                <h3>Dërgim i Shpejtë</h3>
                <p>Garantojmë që pica juaj të arrijë e nxehtë dhe e freskët në derën tuaj brenda 30 minutash nga porosia.</p>
            </div>

        </div>
    </section>

</body>
</html>