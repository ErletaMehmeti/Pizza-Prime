<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontakt - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #f9f9f9; color: #333; overflow-x: hidden; }

    /* NAVBAR */
    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; letter-spacing: -1px; }
    .btn-outline { border: 2px solid #3cb54a; color: #3cb54a; padding: 10px 25px; border-radius: 5px; text-decoration: none; font-weight: 600; transition: 0.3s; }
    .btn-outline:hover { background: #3cb54a; color: white; }

    /* HEADER */
    .page-header { background: #005c3a; color: white; text-align: center; padding: 80px 20px; }
    .page-header h1 { font-size: 42px; font-weight: 800; margin-bottom: 10px; }
    .page-header p { font-size: 18px; opacity: 0.8; }

    /* KONTAKTI */
    .contact-container { max-width: 1100px; margin: -40px auto 80px; padding: 0 20px; display: flex; gap: 30px; flex-wrap: wrap; }
    
    /* Info Boxes */
    .contact-info { flex: 1; min-width: 300px; display: flex; flex-direction: column; gap: 20px; }
    .info-box { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; transition: 0.3s; }
    .info-box:hover { transform: translateX(5px); border-left: 4px solid #3cb54a; }
    .info-icon { font-size: 30px; background: #e8f5e9; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 50%; color: #3cb54a; }
    .info-text h3 { font-size: 18px; color: #222; margin-bottom: 5px; }
    .info-text p { color: #666; font-size: 15px; }

    /* Formulari */
    .contact-form { flex: 1.5; min-width: 300px; background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .contact-form h2 { font-size: 28px; color: #005c3a; margin-bottom: 25px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #444; }
    .form-group input, .form-group textarea { width: 100%; padding: 14px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; font-size: 15px; transition: 0.3s; background: #f9f9f9;}
    .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #3cb54a; background: #fff; }
    .submit-btn { width: 100%; padding: 15px; background: #3cb54a; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
    .submit-btn:hover { background: #2e9a3a; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(60, 181, 74, 0.3); }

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

    <section class="page-header">
        <h1>Na Kontaktoni</h1>
        <p>Jemi gjithmonë këtu për t'ju shërbyer. Dërgoni një mesazh ose na vizitoni!</p>
    </section>

    <div class="contact-container">
        
        <!-- Të dhënat e kontaktit -->
        <div class="contact-info">
            <div class="info-box">
                <div class="info-icon">📍</div>
                <div class="info-text">
                    <h3>Adresa</h3>
                    <p>Rr. Agim Ramadani, Prishtinë 10000</p>
                </div>
            </div>
            <div class="info-box">
                <div class="info-icon">📞</div>
                <div class="info-text">
                    <h3>Telefoni</h3>
                    <p>+383 44 123 456</p>
                </div>
            </div>
            <div class="info-box">
                <div class="info-icon">✉️</div>
                <div class="info-text">
                    <h3>Email</h3>
                    <p>info@pizzaprime.com</p>
                </div>
            </div>
            <div class="info-box">
                <div class="info-icon">🕒</div>
                <div class="info-text">
                    <h3>Orari i Punës</h3>
                    <p>E Hënë - E Diel: 10:00 - 23:00</p>
                </div>
            </div>
        </div>

        <!-- Formulari i kontaktit -->
        <div class="contact-form">
            <h2>Dërgo një Mesazh</h2>
            <form action="#" method="POST">
                <div class="form-group">
                    <label>Emri dhe Mbiemri</label>
                    <input type="text" placeholder="Shkruaj emrin tënd" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" placeholder="Shkruaj email-in tënd" required>
                </div>
                <div class="form-group">
                    <label>Subjekti</label>
                    <input type="text" placeholder="Për çfarë dëshiron të kontaktohesh?" required>
                </div>
                <div class="form-group">
                    <label>Mesazhi</label>
                    <textarea rows="5" placeholder="Shkruaj mesazhin tënd këtu..." required></textarea>
                </div>
                <button type="submit" class="submit-btn">Dërgo Mesazhin</button>
            </form>
        </div>

    </div>

    <footer>
        &copy; 2026 Pizza Prime. Të gjitha të drejtat e rezervuara.
    </footer>
</body>
</html>