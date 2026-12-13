<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyr / Regjistrohu - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #fff; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .login-box { background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; margin-bottom: 30px; }
    .form-group { margin-bottom: 20px; text-align: left; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
    .form-group input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 16px; }
    .btn-solid { width: 100%; background: #3cb54a; color: white; padding: 14px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
    .btn-solid:hover { background: #2e9a3a; }
    .link { display: block; margin-top: 20px; color: #666; text-decoration: none; font-size: 14px; }
    .link:hover { color: #000; }
</style>
</head>
<body>

    <div class="login-box">
        <div class="logo-text">PIZZA PRIME</div>
        <h2 style="margin-bottom: 20px; font-weight: 600;">Hyr në Llogarinë Tënde</h2>
        
        <form action="hyr.php" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" placeholder="shkruaj email-in" required>
            </div>
            <div class="form-group">
                <label>Fjalëkalimi</label>
                <input type="password" placeholder="********" required>
            </div>
            <button type="submit" class="btn-solid">Hyr</button>
        </form>
        
        <a href="index.php" class="link">← Kthehu në Ballinë</a>
    </div>

</body>
</html>