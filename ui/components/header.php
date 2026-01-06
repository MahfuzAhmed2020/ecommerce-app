<?php
include '../config/session.php';
?>
<nav>
    <a href="products.php">Products</a> |
    <a href="cart.php">Cart</a> |
    <a href="orders.php">Orders</a> |
    <a href="addresses.php">My Addresses</a> |
    <a href="quote.php">Request Quote</a> |
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
    <?php endif; ?>
</nav>
<hr>
