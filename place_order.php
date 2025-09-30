<?php
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("<h2 style='color:red;text-align:center;'>⚠ Please login first to place an order.</h2>");
}

$user_id = $_SESSION['user_id'];
$total   = 0;

// Calculate total order amount
foreach ($_SESSION['cart'] as $id => $qty) {
    $res  = $mysqli->query("SELECT * FROM food_items WHERE id=$id");
    $item = $res->fetch_assoc();
    $total += $item['price'] * $qty;
}

// Insert order
$mysqli->query("INSERT INTO orders (user_id,total) VALUES ($user_id,$total)");
$order_id = $mysqli->insert_id;

// Insert each ordered item & update stock
foreach ($_SESSION['cart'] as $id => $qty) {
    $res  = $mysqli->query("SELECT * FROM food_items WHERE id=$id");
    $item = $res->fetch_assoc();
    $price = $item['price'];

    $mysqli->query("INSERT INTO order_items (order_id,food_id,quantity,price)
                    VALUES ($order_id,$id,$qty,$price)");

    $mysqli->query("UPDATE food_items SET quantity=quantity-$qty WHERE id=$id");
}

// Clear cart
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 100px auto;
            text-align: center;
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }
        h1 {
            color: #27ae60;
            font-size: 28px;
            margin-bottom: 10px;
        }
        p {
            font-size: 18px;
            color: #333;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #27ae60;
            color: #fff;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }
        .btn:hover {
            background: #219150;
        }
        .icon {
            font-size: 60px;
            color: #27ae60;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">✅</div>
        <h1>Order Placed Successfully!</h1>
        <p>Thank you for your order. Your Order ID is <strong>#<?php echo $order_id; ?></strong>.</p>
        <p>Total Amount: <strong>₹<?php echo number_format($total, 2); ?></strong></p>
        <a href="menu.php" class="btn">🍴 Back to Menu</a>
    </div>
</body>
</html> 
