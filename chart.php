<?php
require_once 'database.php';
$user_id = 1; 

if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $check = $conn->query("SELECT * FROM Shopping_Cart WHERE User_ID = $user_id AND Product_ID = $product_id");
    
    if ($check->num_rows > 0) {
        $conn->query("UPDATE Shopping_Cart SET Quantity = Quantity + 1 WHERE User_ID = $user_id AND Product_ID = $product_id");
    } else {
        $conn->query("INSERT INTO Shopping_Cart (User_ID, Product_ID, Quantity) VALUES ($user_id, $product_id, 1)");
    }
    header("Location: cart.php");
    exit();
}

$cart_items = $conn->query("SELECT c.Cart_ID, p.Product_Name, p.Price, p.Shop_Name, c.Quantity 
                            FROM Shopping_Cart c JOIN Products p ON c.Product_ID = p.Product_ID 
                            WHERE c.User_ID = $user_id");
$grand_total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --shopee-orange: #ee4d2d; }
        .text-shopee { color: var(--shopee-orange) !important; }
        .btn-shopee { background-color: var(--shopee-orange); color: white; border: none; }
        body { background-color: #f5f5f5; font-family: -apple-system, sans-serif; }
    </style>
</head>
<body>

<div class="container my-3" style="padding-bottom: 120px;">
    <h5 class="fw-bold mb-3"><a href="index.php" class="text-dark text-decoration-none"><i class="fas fa-arrow-left me-2"></i></a>Shopping Cart (<?php echo $cart_items->num_rows; ?>)</h5>
    
    <?php if($cart_items->num_rows > 0): ?>
        <?php while($item = $cart_items->fetch_assoc()): 
            $grand_total += ($item['Price'] * $item['Quantity']);
        ?>
            <div class="card mb-2 border-0 shadow-sm p-3 bg-white">
                <div class="fw-bold text-secondary mb-1" style="font-size: 12px;"><i class="fas fa-store me-1"></i> <?php echo htmlspecialchars($item['Shop_Name']); ?></div>
                <div class="d-flex align-items-center justify-content-between">
                    <div style="max-width: 70%;">
                        <div class="text-truncate small"><?php echo htmlspecialchars($item['Product_Name']); ?></div>
                        <div class="text-shopee fw-bold small">₱<?php echo number_format($item['Price'], 2); ?></div>
                    </div>
                    <div class="text-muted fw-bold small">x<?php echo $item['Quantity']; ?></div>
                </div>
            </div>
        <?php endwhile; ?>
        
        <div class="fixed-bottom bg-white border-top p-3 d-flex justify-content-between align-items-center shadow" style="bottom: 0px;">
            <div>
                <div class="text-muted small">Total Payment:</div>
                <div class="text-shopee fs-4 fw-bold">₱<?php echo number_format($grand_total, 2); ?></div>
            </div>
            <button class="btn btn-shopee px-4 py-2 fw-bold rounded-1">Check Out</button>
        </div>
    <?php else: ?>
        <div class="text-center my-5 py-5 text-muted">
            <i class="fas fa-shopping-bag fs-1 mb-2 text-secondary"></i>
            <p class="small">Walang laman ang iyong cart.</p>
            <a href="index.php" class="btn btn-shopee btn-sm">Mamili Na</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>