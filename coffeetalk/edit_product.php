<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Edit Product – CoffeeTalk</title><link rel="stylesheet" href="style.css"></head>
<body>
<nav class="navbar">
    <a href="index.php" class="nav-logo"><img src="images/logo.png" alt="Logo"><span>CoffeeTalk</span></a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="product_list.php">Products</a></li>
        <li><a href="logout.php" class="nav-login">Logout</a></li>
    </ul>
</nav>
<div style="padding:60px;text-align:center;">
    <h2 style="font-family:'Playfair Display',serif;color:#3b1f0e;">Edit Product</h2>
    <p style="color:#888;margin-top:12px;">This page is under construction.</p>
</div>
</body>
</html>
