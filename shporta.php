<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shporta - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #f9f9f9; color: #333; }
    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; background: #fff; border-bottom: 1px solid #eee; }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; }
    .btn-outline { border: 1px solid #3cb54a; color: #3cb54a; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; transition: 0.3s; }
    .btn-outline:hover { background: #3cb54a; color: white; }
    
    .cart-container { max-width: 800px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .cart-container h1 { text-align: center; color: #005c3a; margin-bottom: 30px; }
    
    .cart-item { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #eee; padding: 15px 0; }
    .cart-item img { width: 80px; height: 80px; object-fit: contain; }
    .item-info { flex-grow: 1; margin-left: 20px; }
    .item-info h3 { font-size: 18px; margin-bottom: 5px; }
    .item-info p { color: #666; }
    .item-price { font-weight: 700; color: #3cb54a; font-size: 18px; }
    
    .cart-total { text-align: right; margin-top: 30px; font-size: 24px; font-weight: 800; }
    .checkout-btn { display: block; width: 100%; padding: 15px; background: #3cb54a; color: white; text-align: center; text-decoration: none; border-radius: 8px; font-size: 18px; font-weight: 600; margin-top: 20px; transition: 0.3s; border: none; cursor: pointer; }
    .checkout-btn:hover { background: #2e9a3a; }
    .empty-cart { text-align: center; font-size: 18px; color: #777; }
</style>
</head>
<body>

    <header class="main-nav">
        <div class="logo"><div class="logo-text">PIZZA PRIME</div></div>
        <div class="nav-actions">
            <a href="index.php" class="btn-outline">Kthehu në Meny</a>
        </div>
    </header>

    <div class="cart-container">
        <h1>Shporta e Porosisë</h1>
        <div id="shporta-content">
            <!-- Përmbajtja mbushet me JavaScript -->
        </div>
    </div>

    <script>
        // Marrim shportën nga memoria
        let shporta = JSON.parse(localStorage.getItem('shporta')) || [];
        let container = document.getElementById('shporta-content');
        let totali = 0;

        if (shporta.length === 0) {
            container.innerHTML = '<p class="empty-cart">Shporta juaj është bosh. Kthehuni në meny për të porositur!</p>';
        } else {
            shporta.forEach((item, index) => {
                let subtotali = item.cmimi * item.sasia;
                totali += subtotali;
                
                container.innerHTML += `
                    <div class="cart-item">
                        <img src="${item.fotoja}" alt="${item.emri}" onerror="this.src='https://via.placeholder.com/80?text=Pa+Foto'">
                        <div class="item-info">
                            <h3>${item.emri} (x${item.sasia})</h3>
                            <p>Çmimi: €${item.cmimi}</p>
                        </div>
                        <div class="item-price">€${subtotali.toFixed(2)}</div>
                    </div>
                `;
            });

            container.innerHTML += `
                <div class="cart-total">Totali: €${totali.toFixed(2)}</div>
                <button class="checkout-btn" onclick="porosit()">Përfundo Porosinë</button>
            `;
        }

        function porosit() {
            if (shporta.length === 0) return;

            // Dërgojmë të dhënat në PHP në formatin JSON
            fetch('porosit.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ shporta: shporta, totali: totali })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Porosia juaj u ruajt me sukses në Databazë!');
                    localStorage.removeItem('shporta'); // Pastro shportën
                    window.location.href = 'index.php'; // Kthehu në ballinë
                } else {
                    alert('❌ Gabim: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Gabim:', error);
                alert('Ndodhi një gabim gjatë dërgimit të porosisë.');
            });
        }
    </script>

</body>
</html>