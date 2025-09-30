<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Food Ordering System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('images/background-food.jpg') no-repeat center center/cover;
            color: #fff;
        }
        header {
            text-align: center;
            padding: 40px 20px;
            background: rgba(0,0,0,0.7);
        }
        header h1 {
            font-size: 36px;
            margin: 0;
            color: #ffcc00;
        }
        nav {
            display: flex;
            justify-content: center;
            background: #ff6600;
            padding: 15px;
            gap: 20px;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        nav a:hover {
            color: #ffcc00;
        }
        .menu-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            padding: 40px 20px;
        }
        .food-card {
            background: #fff;
            color: #333;
            width: 300px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 18px rgba(0,0,0,0.3);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .food-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.5);
        }
        .food-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .info {
            padding: 20px;
            text-align: center;
        }
        .info h3 {
            margin: 10px 0;
            color: #ff6600;
        }
        .info p {
            font-size: 14px;
            margin-bottom: 15px;
        }
        button {
            padding: 10px 20px;
            background: #ff6600;
            border: none;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #e05500;
        }
        footer {
            text-align: center;
            padding: 15px;
            background: rgba(0,0,0,0.7);
            margin-top: 30px;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome to Foodie's Hub 🍴</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
</nav>

<section class="menu-container">
    <div class="food-card">
        <img src="images/pizza.jpg" alt="Pizza">
        <div class="info">
            <h3>Delicious Pizza</h3>
            <p>Cheesy and loaded with toppings.</p>
            <button>Order Now</button>
        </div>
    </div>

    <div class="food-card">
        <img src="images/burger.jpg" alt="Burger">
        <div class="info">
            <h3>Classic Burger</h3>
            <p>Juicy beef patty with fresh veggies.</p>
            <button>Order Now</button>
        </div>
    </div>

    <div class="food-card">
        <img src="images/drinks.jpg" alt="Drinks">
        <div class="info">
            <h3>Refreshing Drinks</h3>
            <p>Cool down with fresh juices & sodas.</p>
            <button>Order Now</button>
        </div>
    </div>
</section>

<footer>
    <p>© 2025 Foodie's Hub | All Rights Reserved</p>
</footer>

</body>
</html>
