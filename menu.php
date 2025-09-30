<?php
session_start();
require 'db.php';
$result = $mysqli->query("SELECT * FROM food_items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Food Menu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 40px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .item-name {
            font-size: 20px;
            font-weight: bold;
            color: #34495e;
            margin-bottom: 10px;
        }
        .price {
            font-size: 18px;
            color: #27ae60;
            margin-bottom: 8px;
        }
        .qty {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }
        .btn {
            display: inline-block;
            text-decoration: none;
            background: #27ae60;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn:hover {
            background: #219150;
        }
        .out {
            color: #e74c3c;
            font-weight: bold;
        }
        .cart-link {
            display: block;
            text-align: center;
            margin-top: 40px;
        }
        .cart-btn {
            text-decoration: none;
            background: #2980b9;
            color: #fff;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }
        .cart-btn:hover {
            background: #21618c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🍽️ Our Food Menu</h1>
        <div class="grid">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="card">
                    <div class="item-name"><?php echo $row['name']; ?></div>
                    <div class="price">₹<?php echo $row['price']; ?></div>
                    <div class="qty">Available: <?php echo $row['quantity']; ?></div>
                    <?php if ($row['quantity'] > 0) { ?>
                        <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn">➕ Add to Cart</a>
                    <?php } else { ?>
                        <div class="out">❌ Out of Stock</div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
        <div class="cart-link">
            <a href="cart.php" class="cart-btn">🛒 Go to Cart</a>
        </div>
    </div>
</body>
</html>
