<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shporta - Pizza Prime</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    
    /* SFONDI I RI: E kuqe e hapur si ballina */
    body { background: #fdf2f2; color: #333; overflow-x: hidden; }

    .top-nav { display: flex; gap: 30px; padding: 15px 10%; font-size: 14px; border-bottom: 1px solid #f5c6cb; }
    .top-nav a { color: #6c757d; text-decoration: none; transition: 0.3s; }
    .top-nav a:hover { color: #c90000; }
    .top-nav a.active { color: #c90000; font-weight: 600; }

    .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 10%; background: #fce4e4; box-shadow: 0 2px 10px rgba(201, 0, 0, 0.05); }
    .logo-text { font-size: 32px; font-weight: 800; color: #c90000; font-style: italic; }
    .btn-outline { border: 1px solid #c90000; color: #c90000; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; transition: 0.3s;}
    .btn-outline:hover { background: #c90000; color: white; }

    .page-header { text-align: center; padding: 50px 20px 20px; }
    /* TITULLI ME TË KUQE TË ERRËT */
    .page-header h1 { font-size: 38px; font-weight: 800; color: #c90000; margin-bottom: 10px; }

    .cart-wrapper { max-width: 1100px; margin: 20px auto 60px; padding: 0 20px; display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap; }

    /* KUTIA E PRODUKTEVE */
    .cart-items-container { flex: 2; min-width: 300px; background: #ffffff; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(201, 0, 0, 0.05); border: 1px solid #f5c6cb;}
    
    .cart-item { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f5c6cb; padding: 20px 0; position: relative;}
    .cart-item:last-child { border-bottom: none; padding-bottom: 0; }
    
    .item-image { width: 90px; height: 90px; background: #fff5f5; border-radius: 10px; padding: 5px; object-fit: contain; }
    
    .item-details { flex-grow: 1; margin-left: 20px; }
    .item-details h3 { font-size: 18px; color: #212529; margin-bottom: 5px; font-weight: 700; }
    .item-details .item-price { color: #6c757d; font-size: 15px; }
    
    .item-actions { display: flex; align-items: center; gap: 20px; }
    .item-subtotal { font-size: 18px; font-weight: 800; color: #c90000; }

    .btn-remove {
        background: #ffe3e3; color: #c90000; border: none; width: 35px; height: 35px;
        border-radius: 50%; font-size: 16px; font-weight: bold; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: 0.3s;
    }
    .btn-remove:hover { background: #c90000; color: white; transform: scale(1.1); }

    /* KUTIA E PËRMBLEDHJES */
    .cart-summary { flex: 1; min-width: 300px; background: #ffffff; border-radius: 15px; padding: 30px; box-shadow: 0 10px 30px rgba(201, 0, 0, 0.08); border-top: 5px solid #c90000; }
    .cart-summary h2 { font-size: 22px; color: #c90000; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px dashed #f5c6cb;}
    
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 16px; color: #495057; }
    .summary-row.total { font-size: 24px; font-weight: 800; color: #212529; margin-top: 20px; border-top: 2px solid #f5c6cb; padding-top: 15px; }
    
    .checkout-btn { 
        display: block; width: 100%; padding: 16px; background: #c90000; color: white; 
        text-align: center; border-radius: 8px; font-size: 18px; font-weight: 700; 
        margin-top: 25px; border: none; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
    }
    .checkout-btn:hover { background: #a00000; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(201, 0, 0, 0.3); }

    .empty-cart { text-align: center; padding: 50px 0; }
    .empty-cart p { font-size: 18px; color: #6c757d; margin-bottom: 20px; }

    @media (max-width: 768px) {
        .cart-wrapper { flex-direction: column; }
        .cart-items-container, .cart-summary { width: 100%; }
        .item-actions { flex-direction: column; gap: 10px; }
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
        <div class="nav-actions"><a href="index.php" class="btn-outline">Shto produkte të tjera</a></div>
    </header>

    <div class="page-header">
        <h1>Shporta e Porosisë</h1>
    </div>

    <div class="cart-wrapper" id="shporta-wrapper">
    </div>

    <script>
        let shporta = JSON.parse(localStorage.getItem('shporta')) || [];
        let wrapper = document.getElementById('shporta-wrapper');
        let totali = 0;

        function renderShporta() {
            if (shporta.length === 0) {
                wrapper.innerHTML = '<div class="empty-cart" style="width:100%; background:#fff; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.05); border:1px solid #f5c6cb;">' +
                    '<p>Shporta juaj është bosh. Kthehuni në meny për të porositur!</p>' +
                    '<a href="index.php" class="btn-outline">Shiko Menunë</a>' +
                    '</div>';
                return;
            }

            let itemsHTML = '<div class="cart-items-container">';
            totali = 0; 
            shporta.forEach((item, index) => {
                let subtotali = item.cmimi * item.sasia;
                totali += subtotali;
                
                itemsHTML += '<div class="cart-item">' +
                    '<img src="' + item.fotoja + '" class="item-image" onerror="this.src=\'https://via.placeholder.com/90?text=Pa+Foto\'">' +
                    '<div class="item-details">' +
                        '<h3>' + item.emri + '</h3>' +
                        '<p class="item-price">Sasia: ' + item.sasia + ' x €' + item.cmimi + '</p>' +
                    '</div>' +
                    '<div class="item-actions">' +
                        '<div class="item-subtotal">€' + subtotali.toFixed(2) + '</div>' +
                        '<button class="btn-remove" onclick="fshijProduktin(' + index + ')" title="Fshij produktin">✕</button>' +
                    '</div>' +
                '</div>';
            });
            itemsHTML += '</div>';

            let summaryHTML = '<div class="cart-summary">' +
                '<h2>Përmbledhje e Porosisë</h2>' +
                '<div class="summary-row">' +
                    '<span>Nëntotali:</span>' +
                    '<span>€' + totali.toFixed(2) + '</span>' +
                '</div>' +
                '<div class="summary-row">' +
                    '<span>Dërgimi:</span>' +
                    '<span>Falas</span>' +
                '</div>' +
                '<div class="summary-row total">' +
                    '<span>Totali:</span>' +
                    '<span>€' + totali.toFixed(2) + '</span>' +
                '</div>' +
                '<button class="checkout-btn" onclick="porosit()">Përfundo Porosinë</button>' +
            '</div>';

            wrapper.innerHTML = itemsHTML + summaryHTML;
        }

        function fshijProduktin(index) {
            if(confirm("A jeni i sigurt që dëshironi ta fshini këtë produkt nga shporta?")) {
                shporta.splice(index, 1);
                localStorage.setItem('shporta', JSON.stringify(shporta));
                renderShporta(); 
            }
        }

        function porosit() {
            if (shporta.length === 0) return;
            fetch('porosit.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ shporta: shporta, totali: totali })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Porosia juaj u pranua me sukses! Faleminderit.');
                    localStorage.removeItem('shporta');
                    window.location.href = 'index.php';
                } else {
                    alert('❌ Gabim: ' + data.message);
                }
            })
            .catch(error => alert('Ndodhi një gabim gjatë dërgimit të porosisë.'));
        }
        renderShporta();
    </script>

</body>
</html>