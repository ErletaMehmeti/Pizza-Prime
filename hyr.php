<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyr - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    
    /* SFONDI SHUMË I BUTË: Rozë pjeshke shumë e lehtë */
    body { background: #fff8f8; color: #333; height: 100vh; display: flex; justify-content: center; align-items: center; overflow: hidden; }

    .login-wrapper {
        display: flex;
        width: 900px;
        height: 550px;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(201, 0, 0, 0.08);
        overflow: hidden;
        position: relative;
        border: 1px solid #fce4e4;
    }

    /* ANA E MAJTË: FOTOJA ME OVERLAY SHUMË TË LEHTË */
    .login-image {
        flex: 1;
        /* Overlay i zbutur: vetëm 35% e kuqe + errësim i lehtë që teksti të lexohet */
        background: linear-gradient(rgba(120, 0, 0, 0.35), rgba(0, 0, 0, 0.45)), 
                    url('https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=800&q=80') center/cover;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        padding: 40px;
        text-align: center;
    }
    .login-image h2 { font-size: 36px; font-weight: 800; margin-bottom: 15px; text-shadow: 0 2px 10px rgba(0,0,0,0.4); }
    .login-image p { font-size: 16px; opacity: 0.95; line-height: 1.6; text-shadow: 0 1px 5px rgba(0,0,0,0.4); }

    /* ANA E DJATHTË: FORMULARI */
    .login-form-container {
        flex: 1;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; margin-bottom: 10px; text-align: center; }
    .login-form-container h3 { text-align: center; color: #495057; font-weight: 600; margin-bottom: 30px; font-size: 20px;}

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #495057; }
    
    .input-wrapper { position: relative; }
    .input-wrapper input {
        width: 100%; padding: 14px 14px 14px 45px; border: 1px solid #f5c6cb; border-radius: 8px;
        font-family: inherit; font-size: 15px; background: #fffafa; transition: 0.3s;
    }
    .input-wrapper input:focus { 
        outline: none; border-color: #c90000; background: #fff; 
        box-shadow: 0 0 0 3px rgba(201, 0, 0, 0.05); 
    }
    
    .input-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); font-size: 18px; color: #adb5bd; }

    /* BUTONI I KUQ */
    .btn-solid {
        width: 100%; padding: 15px; background: #c90000; color: white; border: none;
        border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s;
        margin-top: 10px;
    }
    .btn-solid:hover { background: #a00000; box-shadow: 0 5px 15px rgba(201, 0, 0, 0.2); transform: translateY(-2px); }

    .login-links {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
        font-size: 14px;
    }
    .login-links a { color: #6c757d; text-decoration: none; transition: 0.3s; }
    .login-links a:hover { color: #c90000; }
    .register-link { font-weight: 600; color: #c90000 !important; }

    @media (max-width: 768px) {
        .login-wrapper { flex-direction: column; width: 90%; height: auto; margin: 20px; }
        .login-image { display: none;}
        .login-form-container { padding: 30px; }
    }
</style>
</head>
<body>

    <div class="login-wrapper">
   
        <div class="login-image">
            <h2>Mirë se vjen përsëri!</h2>
            <p>Hyr në llogarinë tënde për të bërë porositë më të shpejta dhe për të ndjekur historikun e porosive.</p>
        </div>

        <div class="login-form-container">
            <div class="logo-text">PIZZA PRIME</div>
            <h3>Hyr në Llogarinë Tënde</h3>
            
            <form action="hyr.php" method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrapper">
                        <span class="input-icon">✉️</span>
                        <input type="email" placeholder="shkruaj@email.com" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Fjalëkalimi</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" placeholder="********" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-solid">Hyr</button>
            </form>

            <div class="login-links">
                <a href="index.php">← Kthehu në Ballinë</a>
                <a href="#" class="register-link">Regjistrohu</a>
            </div>
        </div>

    </div>

</body>
</html>