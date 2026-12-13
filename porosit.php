<?php
require_once "config.php";

// Marrim të dhënat JSON që dërgon JavaScript
$data = json_decode(file_get_contents("php://input"), true);

if ($data && isset($data['shporta'])) {
    try {
        // 1. Krijojmë një porosi të re në tabelën 'orders'
        // Për testim, po e vendosim customer_id = 1 (klient anonim).
        // Nëse ke tabelë 'customers' bosh, kjo do të dështojë nëse ka lidhje (Foreign Key). 
        // Nëse dështon, thjesht fshij 'customer_id' nga kodi më poshtë.
        $totali = $data['totali'];
        
        $sqlOrder = "INSERT INTO orders (customer_id, order_date, total, status) 
                     VALUES (1, NOW(), :totali, 'Pending')";
        $stmtOrder = $conn->prepare($sqlOrder);
        $stmtOrder->execute([':totali' => $totali]);
        
        // Marrim ID-në e porosisë që sapo u krijua
        $order_id = $conn->lastInsertId();

        // 2. Ruajmë çdo produkt te tabela 'order_items'
        $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                    VALUES (:order_id, :product_id, :quantity, :price)";
        $stmtItem = $conn->prepare($sqlItem);

        foreach ($data['shporta'] as $item) {
            $stmtItem->execute([
                ':order_id' => $order_id,
                ':product_id' => 1, // Për testim po e vendosim 1 (ose merr ID-në e saktë nga JS)
                ':quantity' => $item['sasia'],
                ':price' => $item['cmimi']
            ]);
        }

        echo json_encode(["success" => true, "message" => "Porosia u ruajt me sukses!"]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Gabim DB: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Shporta është bosh!"]);
}
?>