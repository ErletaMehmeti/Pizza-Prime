<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontakt - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #fff8f8; color: #333; overflow-x: hidden; }
    .top-nav { display: flex; gap: 30px; padding: 15px 10%; font-size: 14px; border-bottom: 1px solid #f5c6cb; }
    .top-nav a { color: #6c757d; text-decoration: none; transition: 0.3s; }
    .top-nav a:hover { color: #c90000; }
    .top-nav a.active { color: #c90000; font-weight: 600; }

    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; background: #fce4e4; box-shadow: 0 2px 10px rgba(201, 0, 0, 0.05); }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; }
    .btn-outline { border: 1px solid #c90000; color: #c90000; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; transition: 0.3s;}
    .btn-outline:hover { background: #c90000; color: white; }

    .page-header { text-align: center; padding: 60px 20px 30px; }
    .page-header h1 { font-size: 42px; font-weight: 800; color: #c90000; margin-bottom: 10px; }
    .page-header p { font-size: 18px; color: #495057; }

    .contact-container { max-width: 1100px; margin: 0 auto 60px; padding: 0 20px; display: flex; gap: 40px; flex-wrap: wrap; align-items: flex-start; }

    .contact-info { flex: 1; min-width: 320px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    
    .info-box { 
        background: #ffffff; padding: 35px 20px; border-radius: 15px; 
        box-shadow: 0 5px 15px rgba(201, 0, 0, 0.05); text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        border: 1px solid #f5c6cb;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .info-box:hover { 
        transform: translateY(-10px) scale(1.02); 
        box-shadow: 0 20px 40px rgba(201, 0, 0, 0.15);
        border-color: #c90000;
    }
    
    .info-icon { 
        font-size: 36px; background: #fff5f5; width: 80px; height: 80px; 
        display: flex; align-items: center; justify-content: center; 
        border-radius: 50%; margin-bottom: 20px; transition: 0.5s ease;
        box-shadow: 0 5px 15px rgba(201, 0, 0, 0.1);
    }

    .info-box:hover .info-icon { 
        background: #c90000; 
        transform: rotateY(360deg);
        box-shadow: 0 8px 20px rgba(201, 0, 0, 0.4);
    }
    
    .info-text h3 { font-size: 18px; color: #212529; margin-bottom: 8px; font-weight: 700;}
    .info-text p { color: #6c757d; font-size: 14px; line-height: 1.6;}
    .contact-form { 
        flex: 1.2; min-width: 320px; background: #ffffff; padding: 40px; 
        border-radius: 15px; box-shadow: 0 10px 30px rgba(201, 0, 0, 0.08); 
        border-top: 5px solid #c90000;
        border-left: 1px solid #f5c6cb;
        border-right: 1px solid #f5c6cb;
        border-bottom: 1px solid #f5c6cb;
    }
    .contact-form h2 { font-size: 28px; color: #c90000; margin-bottom: 25px; }
    
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #495057; }
    .form-group input, .form-group textarea { 
        width: 100%; padding: 14px; border: 1px solid #f5c6cb; border-radius: 8px; 
        font-family: inherit; font-size: 15px; background: #fffafa; transition: 0.3s;
    }
    
    .form-group input:focus, .form-group textarea:focus { 
        outline: none; border-color: #c90000; background: #fff; 
        box-shadow: 0 0 10px rgba(201, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    .submit-btn { 
        width: 100%; padding: 16px; background: #c90000; color: white; border: none; 
        border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s;
    }
    .submit-btn:hover { 
        background: #a00000; 
        transform: translateY(-3px); 
        box-shadow: 0 8px 20px rgba(201, 0, 0, 0.4); 
    }

    @media (max-width: 768px) {
        .contact-container { flex-direction: column; }
        .contact-info { grid-template-columns: 1fr; width: 100%; }
        .contact-form { padding: 25px; width: 100%; }
        .page-header h1 { font-size: 32px; }
    }
</style>
</head>
<body>

    <div class="top-nav">
        <a href="index.php">Ballina</a>
        <a href="rreth-nesh.php">Rreth Nesh</a>
        <a href="kontakt.php" class="active">Kontakt</a>
    </div>

    <header class="main-nav">
        <div class="logo"><div class="logo-text">PIZZA PRIME</div></div>
        <div class="nav-actions"><a href="index.php" class="btn-outline">Kthehu në Ballinë</a></div>
    </header>

    <div class="page-header">
        <h1>Na Kontaktoni</h1>
        <p>Jemi gjithmonë këtu për t'ju shërbyer. Dërgoni një mesazh ose na vizitoni!</p>
    </div>

    <div class="contact-container">
        <div class="contact-info">
            
            <div class="info-box">
                <div class="info-icon">📍</div>
                <div class="info-text">
                    <h3>Adresa</h3>
                    <p>Rr. Agim Ramadani<br>Prishtinë 10000</p>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">📞</div>
                <div class="info-text">
                    <h3>Telefoni</h3>
                    <p>+383 44 123 456<br>+383 49 987 654</p>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">✉️</div>
                <div class="info-text">
                    <h3>Email</h3>
                    <p>info@pizzaprime.com<br>support@pizzaprime.com</p>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">🕒</div>
                <div class="info-text">
                    <h3>Orari</h3>
                    <p>E Hënë - E Diel<br>10:00 - 23:00</p>
                </div>
            </div>

        </div>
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
                    <label>Mesazhi</label>
                    <textarea rows="4" placeholder="Shkruaj mesazhin tënd këtu..." required></textarea>
                </div>
                <button type="submit" class="submit-btn">Dërgo Mesazhin</button>
            </form>
        </div>

    </div>

</body>
</html>