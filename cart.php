<?php
session_start();
require 'db.php';

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 80px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #27ae60;
            color: #fff;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .total {
            text-align: right;
            font-size: 18px;
            margin-top: 15px;
            font-weight: bold;
            color: #2c3e50;
        }
        .btn {
            display: inline-block;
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
        .empty {
            text-align: center;
            color: #e74c3c;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 My Cart</h1>

        <?php
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "<p class='empty'>Your cart is empty.</p>";
        } else {
            echo "<table>";
            echo "<tr><th>Item</th><th>Quantity</th><th>Price</th><th>Subtotal</th></tr>";

            foreach ($_SESSION['cart'] as $id => $qty) {
                $res  = $mysqli->query("SELECT * FROM food_items WHERE id=$id");
                $item = $res->fetch_assoc();
                $subtotal = $item['price'] * $qty;
                $total   += $subtotal;

                echo "<tr>
                        <td>{$item['name']}</td>
                        <td>$qty</td>
                        <td>₹{$item['price']}</td>
                        <td>₹$subtotal</td>
                      </tr>";
            }

            echo "</table>";
            echo "<p class='total'>Total: ₹" . number_format($total, 2) . "</p>";
            echo "<div style='text-align:center;'><a href='place_order.php' class='btn'>✅ Place Order</a></div>";
        }
        ?>
    </div>
</body>
</html>
