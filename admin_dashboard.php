<?php
session_start();
require 'db.php';
if (!isset($_SESSION['admin_id'])) die("Not authorized");

echo "<h2>Manage Food Items</h2>";
$result=$mysqli->query("SELECT * FROM food_items");
while($row=$result->fetch_assoc()){
    echo $row['name']." Rs.".$row['price']." Qty: ".$row['quantity'];
    echo " <a href='delete_item.php?id=".$row['id']."'>Delete</a><br>";
}
?>
<form method="post" action="add_item.php">
  <h3>Add Item</h3>
  Name: <input type="text" name="name">
  Price: <input type="number" name="price">
  Qty: <input type="number" name="qty">
  <button type="submit">Add</button>
</form>

<h2>Orders</h2>
<?php
$orders=$mysqli->query("SELECT * FROM orders ORDER BY id DESC");
while($o=$orders->fetch_assoc()){
    echo "Order #".$o['id']." Total Rs.".$o['total']."<br>";
    $items=$mysqli->query("SELECT * FROM order_items WHERE order_id=".$o['id']);
    while($i=$items->fetch_assoc()){
        $food=$mysqli->query("SELECT * FROM food_items WHERE id=".$i['food_id'])->fetch_assoc();
        echo " - ".$food['name']." x ".$i['quantity']."<br>";
    }
}
?>
