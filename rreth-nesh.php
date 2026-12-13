<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rreth Nesh - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #fff; color: #333; overflow-x: hidden; }

    /* NAVBAR */
    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; letter-spacing: -1px; }
    .btn-outline { border: 2px solid #3cb54a; color: #3cb54a; padding: 10px 25px; border-radius: 5px; text-decoration: none; font-weight: 600; transition: 0.3s; }
    .btn-outline:hover { background: #3cb54a; color: white; }

    /* HERO SECTION */
    .hero-about {
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
        url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1920&q=80') center/cover;
        color: white; text-align: center; padding: 120px 20px;
    }
    .hero-about h1 { font-size: 48px; font-weight: 800; margin-bottom: 15px; }
    .hero-about p { font-size: 20px; max-width: 700px; margin: auto; opacity: 0.9; line-height: 1.6; }

    /* CONTENT SECTION */
    .content-section { padding: 80px 10%; display: flex; gap: 50px; align-items: center; flex-wrap: wrap; }
    .text-content { flex: 1; min-width: 300px; }
    .text-content h2 { font-size: 36px; color: #005c3a; margin-bottom: 20px; }
    .text-content p { font-size: 17px; line-height: 1.8; color: #555; margin-bottom: 20px; }
    .image-content { flex: 1; min-width: 300px; }
    .image-content img { width: 100%; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }

    /* FEATURES (Vlerat) */
    .features { background: #f9f9f9; padding: 80px 10%; text-align: center; }
    .features h2 { font-size: 36px; color: #005c3a; margin-bottom: 50px; }
    .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
    .feature-box { background: white; padding: 40px 20px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: 0.3s; }
    .feature-box:hover { transform: translateY(-10px); }
    .feature-box .icon { font-size: 40px; margin-bottom: 15px; }
    .feature-box h3 { font-size: 22px; margin-bottom: 15px; color: #222; }
    .feature-box p { color: #666; font-size: 15px; }

    /* FOOTER */
    footer { background: #111; color: #aaa; text-align: center; padding: 30px; font-size: 14px; }
</style>
</head>
<body>

    <header class="main-nav">
        <div class="logo"><div class="logo-text">PIZZA PRIME</div></div>
        <div class="nav-actions">
            <a href="index.php" class="btn-outline">Kthehu në Ballinë</a>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero-about">
        <h1>Historia Jonë</h1>
        <p>Nga një pasion i vogël për gatimin, te piceria më e dashur në qytet. Zbulo pse Pizza Prime është zgjedhja e parë për ata që kërkojnë shije të vërtetë.</p>
    </section>

    <!-- Përmbajtja -->
    <section class="content-section">
        <div class="text-content">
            <h2>Pasioni për Pizza</h2>
            <p>Pizza Prime lindi nga një ëndërr e thjeshtë: të krijojmë një vend ku njerëzit mblidhen për të shijuar ushqimin më të mirë, të bërë me dashuri dhe përbërës të freskët.</p>
            <p>Çdo brumë që përgatisim kalon nëpër një proces fermentimi 48-orësh, duke i dhënë picës një strukturë unike dhe shije të paharrueshme. Furra jonë me dru dhe përbërësit e importuar direkt nga Italia janë sekreti i suksesit tonë.</p>
            <a href="index.php" class="btn-outline" style="display:inline-block; margin-top: 10px;">Shiko Menunë</a>
        </div>
        <div class="image-content">
            <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=800&q=80" alt="Pizza Chef">
        </div>
    </section>

    <!-- Vlerat -->
    <section class="features">
        <h2>Pse të Zgjedhësh Pizza Prime?</h2>
        <div class="features-grid">
            <div class="feature-box">
                <div class="icon">🍕</div>
                <h3>Përbërës të Freskët</h3>
                <p>Përdorim vetëm domate San Marzano, mozzarella të vërtetë dhe borzilok të freskët.</p>
            </div>
            <div class="feature-box">
                <div class="icon">🔥</div>
                <h3>Pjekje me Dru</h3>
                <p>Furra tradicionale italiane i jep picës atë koren e krokante dhe aromën e mrekullueshme.</p>
            </div>
            <div class="feature-box">
                <div class="icon">🚀</div>
                <h3>Dërgim i Shpejtë</h3>
                <p>Garantojmë që pica juaj të arrijë e nxehtë dhe e freskët në derën tuaj brenda 30 minutash.</p>
            </div>
        </div>
    </section>

    <footer>
        &copy; 2026 Pizza Prime. Të gjitha të drejtat e rezervuara.
    </footer>
</body>
</html>